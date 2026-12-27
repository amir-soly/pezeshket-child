<?php
/**
 * Plugin Name: اعلان‌های پزشکت
 * Description: پوش نوتیفیکیشن وب برای مقالات، کمپین‌ها و پیام‌های مشاوره.
 * Version: 0.2.3
 * Requires PHP: 8.2
 * Author: امیررضا سلیمانی
 * Text Domain: pezeshket-push
 */

defined( 'ABSPATH' ) || exit;

use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;

define( 'PZ_PUSH_DIR', plugin_dir_path( __FILE__ ) );
define( 'PZ_PUSH_URL', plugin_dir_url( __FILE__ ) );
define( 'PZ_PUSH_VERSION', '0.2.3' );
define( 'PZ_PUSH_SCHEMA_VERSION', '0.2.0' );
require_once PZ_PUSH_DIR . 'vendor/autoload.php';

function pz_push_table( $name ) {
    global $wpdb;
    return $wpdb->prefix . 'pz_push_' . $name;
}

function pz_push_activate() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta( 'CREATE TABLE ' . pz_push_table( 'subscriptions' ) . " (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        endpoint_hash char(64) NOT NULL,
        recipient_code char(20) NOT NULL,
        endpoint text NOT NULL,
        p256dh varchar(255) NOT NULL,
        auth varchar(255) NOT NULL,
        topics varchar(80) NOT NULL,
        user_id bigint(20) unsigned NOT NULL DEFAULT 0,
        created_at datetime NOT NULL,
        updated_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY endpoint_hash (endpoint_hash),
        UNIQUE KEY recipient_code (recipient_code),
        KEY user_id (user_id)
    ) $charset;" );
    dbDelta( 'CREATE TABLE ' . pz_push_table( 'campaigns' ) . " (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        kind varchar(20) NOT NULL,
        target_subscription bigint(20) unsigned NOT NULL DEFAULT 0,
        target_user_id bigint(20) unsigned NOT NULL DEFAULT 0,
        title varchar(120) NOT NULL,
        body varchar(255) NOT NULL,
        url text NOT NULL,
        icon_id bigint(20) unsigned NOT NULL DEFAULT 0,
        image_id bigint(20) unsigned NOT NULL DEFAULT 0,
        status varchar(20) NOT NULL DEFAULT 'pending',
        cursor_id bigint(20) unsigned NOT NULL DEFAULT 0,
        sent int(11) unsigned NOT NULL DEFAULT 0,
        failed int(11) unsigned NOT NULL DEFAULT 0,
        created_at datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY status (status)
    ) $charset;" );
    if ( ! get_option( 'pz_push_vapid_public' ) ) {
        $keys = VAPID::createVapidKeys();
        add_option( 'pz_push_vapid_public', $keys['publicKey'], '', false );
        add_option( 'pz_push_vapid_private', $keys['privateKey'], '', false );
    }
    update_option( 'pz_push_schema_version', PZ_PUSH_SCHEMA_VERSION, false );
}
register_activation_hook( __FILE__, 'pz_push_activate' );
add_action( 'init', static function () {
    if ( get_option( 'pz_push_schema_version' ) !== PZ_PUSH_SCHEMA_VERSION ) {
        pz_push_activate();
    }
}, 5 );

function pz_push_target_url( $url ) {
    $url = esc_url_raw( $url, array( 'https' ) );
    $host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
    $own = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
    return in_array( $host, array( $own, 'web.pezeshket.com' ), true ) ? $url : '';
}

function pz_push_endpoint_allowed( $url ) {
    $port = wp_parse_url( $url, PHP_URL_PORT );
    if ( 'https' !== wp_parse_url( $url, PHP_URL_SCHEME ) || strlen( $url ) > 2048 || ( $port && 443 !== $port ) ) {
        return false;
    }
    $host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
    foreach ( array( 'fcm.googleapis.com', 'push.services.mozilla.com', 'notify.windows.com', 'push.apple.com' ) as $domain ) {
        if ( $host === $domain || str_ends_with( $host, '.' . $domain ) ) {
            return true;
        }
    }
    return false;
}

function pz_push_rest_permission( $request ) {
    $origin = (string) $request->get_header( 'origin' );
    $site_origin = home_url( '/', 'https' );
    $origin_host = wp_parse_url( $origin, PHP_URL_HOST );
    return $origin && 'https' === wp_parse_url( $origin, PHP_URL_SCHEME )
        && $origin_host === wp_parse_url( $site_origin, PHP_URL_HOST )
        && wp_verify_nonce( (string) $request->get_header( 'x-wp-nonce' ), 'wp_rest' );
}

function pz_push_rate_limited() {
    $ip = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' );
    $key = 'pz_push_rate_' . substr( hash( 'sha256', $ip ), 0, 24 );
    $count = (int) get_transient( $key );
    if ( $count >= 300 ) {
        return true;
    }
    set_transient( $key, $count + 1, MINUTE_IN_SECONDS );
    return false;
}

function pz_push_rest_subscribe( $request ) {
    global $wpdb;
    if ( pz_push_rate_limited() ) {
        return new WP_Error( 'rate_limited', 'کمی بعد دوباره تلاش کنید.', array( 'status' => 429 ) );
    }
    $data = $request->get_json_params();
    $endpoint = is_string( $data['endpoint'] ?? null ) ? $data['endpoint'] : '';
    $keys = is_array( $data['keys'] ?? null ) ? $data['keys'] : array();
    $p256dh = is_string( $keys['p256dh'] ?? null ) ? $keys['p256dh'] : '';
    $auth = is_string( $keys['auth'] ?? null ) ? $keys['auth'] : '';
    $selected = is_array( $data['topics'] ?? null ) ? $data['topics'] : array();
    $topics = array_values( array_intersect( array( 'article', 'promo', 'consultation' ), $selected ) );
    if ( ! pz_push_endpoint_allowed( $endpoint ) || ! preg_match( '/^[A-Za-z0-9_-]{80,200}$/', $p256dh )
        || ! preg_match( '/^[A-Za-z0-9_-]{15,50}$/', $auth ) || ! $topics ) {
        return new WP_Error( 'invalid_subscription', 'اطلاعات اشتراک معتبر نیست.', array( 'status' => 400 ) );
    }
    $hash = hash( 'sha256', $endpoint );
    $now = current_time( 'mysql', true );
    $result = $wpdb->query( $wpdb->prepare(
        'INSERT INTO ' . pz_push_table( 'subscriptions' ) . ' (endpoint_hash,recipient_code,endpoint,p256dh,auth,topics,user_id,created_at,updated_at) VALUES (%s,%s,%s,%s,%s,%s,%d,%s,%s)
        ON DUPLICATE KEY UPDATE p256dh=VALUES(p256dh),auth=VALUES(auth),topics=VALUES(topics),user_id=VALUES(user_id),updated_at=VALUES(updated_at)',
        $hash, wp_generate_password( 20, false, false ), $endpoint, $p256dh, $auth, ',' . implode( ',', $topics ) . ',', get_current_user_id(), $now, $now
    ) );
    if ( false === $result ) {
        return new WP_Error( 'storage_failed', 'ذخیره اشتراک انجام نشد.', array( 'status' => 500 ) );
    }
    $code = $wpdb->get_var( $wpdb->prepare( 'SELECT recipient_code FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE endpoint_hash=%s', $hash ) );
    return array( 'ok' => true, 'code' => $code );
}

function pz_push_rest_unsubscribe( $request ) {
    global $wpdb;
    if ( pz_push_rate_limited() ) {
        return new WP_Error( 'rate_limited', 'کمی بعد دوباره تلاش کنید.', array( 'status' => 429 ) );
    }
    $endpoint = (string) $request->get_param( 'endpoint' );
    if ( pz_push_endpoint_allowed( $endpoint ) ) {
        $wpdb->delete( pz_push_table( 'subscriptions' ), array( 'endpoint_hash' => hash( 'sha256', $endpoint ) ), array( '%s' ) );
    }
    return array( 'ok' => true );
}

add_action( 'rest_api_init', static function () {
    register_rest_route( 'pezeshket-push/v1', '/subscription', array(
        array( 'methods' => 'POST', 'callback' => 'pz_push_rest_subscribe', 'permission_callback' => 'pz_push_rest_permission' ),
        array( 'methods' => 'DELETE', 'callback' => 'pz_push_rest_unsubscribe', 'permission_callback' => 'pz_push_rest_permission' ),
    ) );
} );

add_action( 'wp_logout', static function ( $user_id ) {
    global $wpdb;
    if ( $user_id ) {
        $wpdb->update( pz_push_table( 'subscriptions' ), array( 'user_id' => 0 ), array( 'user_id' => $user_id ), array( '%d' ), array( '%d' ) );
    }
} );

function pz_push_enqueue( $kind, $title, $body, $url, $recipient_id = 0, $icon_id = 0, $image_id = 0, $recipient_user_id = 0 ) {
    global $wpdb;
    if ( ! in_array( $kind, array( 'article', 'promo', 'consultation', 'custom' ), true ) || ( 'consultation' === $kind && ! $recipient_id && ! $recipient_user_id ) ) {
        return false;
    }
    $url = pz_push_target_url( $url );
    if ( ! $url ) {
        return false;
    }
    if ( 'consultation' === $kind ) {
        $title = 'پیام جدید مشاوره';
        $body = 'برای دیدن پیام، وارد حساب پزشکت شوید.';
    }
    $result = $wpdb->insert( pz_push_table( 'campaigns' ), array(
        'kind' => $kind, 'target_subscription' => absint( $recipient_id ), 'target_user_id' => absint( $recipient_user_id ),
        'title' => mb_substr( sanitize_text_field( $title ), 0, 100 ),
        'body' => mb_substr( sanitize_text_field( $body ), 0, 200 ),
        'url' => $url,
        'icon_id' => $icon_id && wp_attachment_is_image( $icon_id ) ? absint( $icon_id ) : 0,
        'image_id' => $image_id && wp_attachment_is_image( $image_id ) ? absint( $image_id ) : 0,
        'status' => 'pending', 'cursor_id' => 0, 'sent' => 0, 'failed' => 0,
        'created_at' => current_time( 'mysql', true ),
    ) );
    if ( $result ) {
        pz_push_schedule();
        return (int) $wpdb->insert_id;
    }
    return false;
}

/** Called by a trusted server-side consultation integration after mapping to a recipient code. */
function pz_push_enqueue_consultation( $recipient_code, $url ) {
    global $wpdb;
    $id = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE recipient_code=%s', $recipient_code ) );
    return $id ? pz_push_enqueue( 'consultation', 'پیام جدید مشاوره', 'برای دیدن پیام، وارد حساب پزشکت شوید.', $url, $id ) : false;
}

function pz_push_schedule() {
    if ( ! wp_next_scheduled( 'pz_push_process_queue' ) ) {
        wp_schedule_single_event( time() + 30, 'pz_push_process_queue' );
    }
}

function pz_push_process_queue() {
    global $wpdb;
    $lock = (int) get_option( 'pz_push_worker_lock', 0 );
    if ( $lock && $lock > time() - 300 ) {
        pz_push_schedule();
        return;
    }
    delete_option( 'pz_push_worker_lock' );
    if ( ! add_option( 'pz_push_worker_lock', time(), '', false ) ) {
        return;
    }
    try {
        $campaign = $wpdb->get_row( 'SELECT * FROM ' . pz_push_table( 'campaigns' ) . " WHERE status='pending' ORDER BY id ASC LIMIT 1" );
        if ( ! $campaign ) {
            return;
        }
        $query = 'SELECT * FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE id > %d';
        $params = array( $campaign->cursor_id );
        if ( ! $campaign->target_subscription && ! $campaign->target_user_id && 'custom' !== $campaign->kind ) {
            $query .= ' AND topics LIKE %s';
            $params[] = '%,' . $wpdb->esc_like( $campaign->kind ) . ',%';
        }
        if ( $campaign->target_subscription ) {
            $query .= ' AND id = %d';
            $params[] = $campaign->target_subscription;
        } elseif ( $campaign->target_user_id ) {
            $query .= ' AND user_id = %d';
            $params[] = $campaign->target_user_id;
        }
        $query .= ' ORDER BY id ASC LIMIT 20';
        $rows = $wpdb->get_results( $wpdb->prepare( $query, $params ) );
        if ( ! $rows ) {
            $wpdb->update( pz_push_table( 'campaigns' ), array( 'status' => 'done' ), array( 'id' => $campaign->id ), array( '%s' ), array( '%d' ) );
            pz_push_schedule();
            return;
        }
        $webpush = new WebPush( array( 'VAPID' => array(
            'subject' => 'mailto:' . get_option( 'admin_email' ),
            'publicKey' => get_option( 'pz_push_vapid_public' ),
            'privateKey' => get_option( 'pz_push_vapid_private' ),
        ) ), array( 'TTL' => 86400, 'urgency' => 'normal', 'batchSize' => 20 ), 8 );
        $by_endpoint = array();
        $icon = $campaign->icon_id ? wp_get_attachment_image_url( $campaign->icon_id, 'full' ) : '';
        $image = $campaign->image_id ? wp_get_attachment_image_url( $campaign->image_id, 'full' ) : '';
        $payload = wp_json_encode( array( 'title' => $campaign->title, 'body' => $campaign->body,
            'url' => $campaign->url, 'tag' => 'pz-' . $campaign->id,
            'icon' => $icon && 'https' === wp_parse_url( $icon, PHP_URL_SCHEME ) ? $icon : '',
            'image' => $image && 'https' === wp_parse_url( $image, PHP_URL_SCHEME ) ? $image : '' ) );
        foreach ( $rows as $row ) {
            $by_endpoint[ $row->endpoint ] = $row;
            $webpush->queueNotification( Subscription::create( array(
                'endpoint' => $row->endpoint, 'publicKey' => $row->p256dh,
                'authToken' => $row->auth, 'contentEncoding' => 'aes128gcm',
            ) ), $payload );
        }
        $sent = 0;
        $failed = 0;
        foreach ( $webpush->flush() as $report ) {
            $row = $by_endpoint[ $report->getEndpoint() ] ?? null;
            if ( $report->isSuccess() ) {
                ++$sent;
            } else {
                ++$failed;
                if ( $row && $report->isSubscriptionExpired() ) {
                    $wpdb->delete( pz_push_table( 'subscriptions' ), array( 'id' => $row->id ), array( '%d' ) );
                }
            }
        }
        $wpdb->query( $wpdb->prepare(
            'UPDATE ' . pz_push_table( 'campaigns' ) . ' SET cursor_id=%d,sent=sent+%d,failed=failed+%d WHERE id=%d',
            end( $rows )->id, $sent, $failed, $campaign->id
        ) );
        pz_push_schedule();
    } catch ( Throwable $error ) {
        error_log( 'Pezeshket push worker: ' . $error->getMessage() );
        pz_push_schedule();
    } finally {
        delete_option( 'pz_push_worker_lock' );
    }
}
add_action( 'pz_push_process_queue', 'pz_push_process_queue' );

add_action( 'transition_post_status', static function ( $new, $old, $post ) {
    if ( 'publish' === $new && 'publish' !== $old && 'post' === $post->post_type && get_option( 'pz_push_auto_articles', false ) ) {
        pz_push_enqueue( 'article', 'مقالهٔ جدید پزشکت', get_the_title( $post ), get_permalink( $post ) );
    }
}, 10, 3 );

require_once PZ_PUSH_DIR . 'inc/admin.php';
require_once PZ_PUSH_DIR . 'inc/frontend.php';
