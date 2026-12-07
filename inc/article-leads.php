<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_article_shop_url() {
    return 'https://pezeshket.com/فروشگاه-سلامتی/';
}

function pezeshket_article_shop_lead_token() {
    return defined( 'PEZESHKET_ARTICLE_LEAD_TOKEN' ) && is_string( PEZESHKET_ARTICLE_LEAD_TOKEN ) ? trim( PEZESHKET_ARTICLE_LEAD_TOKEN ) : '';
}

function pezeshket_article_shop_lead() {
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! check_ajax_referer( 'pezeshket_article_shop_lead', '_ajax_nonce', false ) ) {
        wp_send_json_error( 'صفحه را تازه کنید و دوباره تلاش کنید.', 403 );
    }

    $token = pezeshket_article_shop_lead_token();
    if ( '' === $token ) {
        wp_send_json_error( 'ثبت شماره فعلاً در دسترس نیست.', 503 );
    }

    $input = $_POST['phone'] ?? '';
    $phone = is_string( $input ) ? trim( wp_unslash( $input ) ) : '';
    $phone = strtr( $phone, array_combine( preg_split( '//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY ), str_split( '01234567890123456789' ) ) );
    if ( ! preg_match( '/\A09[0-9]{9}\z/', $phone ) ) {
        wp_send_json_error( 'شماره تماس باید ۱۱ رقم باشد و با ۰۹ شروع شود.', 422 );
    }

    // Hash the address so the limiter doesn't store the visitor's phone number.
    $limit = 'pezeshket_article_lead_' . wp_hash( $_SERVER['REMOTE_ADDR'] ?? '' );
    $attempts = (int) get_transient( $limit );
    if ( $attempts >= 5 ) {
        wp_send_json_error( 'لطفاً چند دقیقه دیگر دوباره تلاش کنید.', 429 );
    }
    set_transient( $limit, $attempts + 1, 5 * MINUTE_IN_SECONDS );

    $response = wp_remote_post( 'https://landing.creditsw.ir/api/public/entry/all-data-create', array(
        'timeout' => 8,
        'redirection' => 0,
        'headers' => array( 'Content-Type' => 'application/json' ),
        'body' => wp_json_encode( array(
            'campaign' => array( 'with_campaign' => false, 'campaign_name' => '', 'phone_number' => $phone ),
            'extra' => array( 'mobile' => $phone, 'landing_slug' => 'moshaverefree', 'data' => '{"params":{"ErrorOrNot":""}}' ),
            'entry' => array(
                'with_entry' => true,
                'token' => $token,
                'number' => $phone,
                'ref' => 'https://landing.creditsw.ir/moshaverefree',
                'type' => '7080120',
                'location' => '5040',
            ),
            'sms' => array( 'token' => '', 'mobile' => $phone ),
        ) ),
    ) );
    $status = wp_remote_retrieve_response_code( $response );
    $result = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( is_wp_error( $response ) || $status < 200 || $status >= 300 || ( $result['success'] ?? true ) === false ) {
        wp_send_json_error( 'ثبت درخواست انجام نشد. لطفاً دوباره تلاش کنید.', 502 );
    }

    wp_send_json_success( 'درخواست شما با موفقیت ثبت شد.' );
}
add_action( 'wp_ajax_pezeshket_article_shop_lead', 'pezeshket_article_shop_lead' );
add_action( 'wp_ajax_nopriv_pezeshket_article_shop_lead', 'pezeshket_article_shop_lead' );
