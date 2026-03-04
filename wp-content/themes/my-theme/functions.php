<?php
// --- フォーム送信後に裏側でGASへデータを送る ---
add_action('wpcf7_mail_sent', 'send_to_gas');

function send_to_gas( $contact_form ) {
    // ▼ ここをあなたのGASのウェブアプリURLに書き換えてください ▼
    $gas_url = 'https://script.google.com/macros/s/AKfycbyAYYpwAwIBIKOooqjeUKAvZ3-10cgljQirwxy6ZDGHk2PgtMyoJVNVR7YaE4glp_zd/exec';
    
    // 送信されたデータを取得
    $submission = WPCF7_Submission::get_instance();
    if ( $submission ) {
        $data = $submission->get_posted_data();
        
        // WordPressからGASへデータを投げる（非同期通信）
        wp_remote_post( $gas_url, array(
            'method'  => 'POST',
            'body'    => json_encode( $data ),
            'headers' => array( 'Content-Type' => 'application/json' ),
            'blocking'=> false // ★ここが魔法の1行。Googleの返事を待たないのでエラーになりません
        ));
    }
}