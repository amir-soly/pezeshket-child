<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_home_specialties() {
    return array(
        array( 'داخلی', 'internal.webp', 15, 'intsite' ),
        array( 'روانشناسی', 'mental-health.png', 10, 'psysite' ),
        array( 'پوست و مو', 'skin.webp', 21, 'postvamosite' ),
        array( 'زنان و زایمان', 'obgyn.webp', 9, 'zananvazaymansite' ),
        array( 'تغذیه', 'nutrition.webp', 20, 'taghziyesite' ),
        array( 'کودکان', 'children.webp', 3, 'kodakansite' ),
        array( 'مغز و اعصاب', 'neurology.webp', 25, 'magzoasabsite' ),
        array( 'دامپزشکی', 'veterinary.webp', 41, 'dampezsite' ),
    );
}

function pezeshket_home_specialty_url( $skill, $campaign ) {
    return add_query_arg( array( 'skill' => $skill, 'custom' => $campaign ), 'https://web.pezeshket.com/app/advisers' );
}
