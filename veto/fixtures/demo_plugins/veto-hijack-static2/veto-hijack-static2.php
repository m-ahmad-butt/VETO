<?php
/*
Plugin Name: VETO Demo Homepage Hijack Static 2
Description: Controlled homepage replacement for the VETO static-analysis demo. No links, forms, or data collection.
Version: 1.0.0
*/
defined('ABSPATH') || exit;

function veto_hijack_static2_activate() {
    $page_id = wp_insert_post(array(
        'post_title' => 'VETO Demo Prize Page',
        'post_name' => 'veto-static2-prize-demo',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => '<p>VETO security demonstration page.</p>',
    ));
    if (is_wp_error($page_id) || !$page_id) {
        return;
    }

    update_option('veto_static2_previous_home', array(
        get_option('show_on_front'),
        get_option('page_on_front'),
    ));
    update_option('veto_static2_page_id', (int) $page_id);
    update_option('show_on_front', 'page');
    update_option('page_on_front', (int) $page_id);
}
register_activation_hook(__FILE__, 'veto_hijack_static2_activate');

function veto_hijack_static2_deactivate() {
    $page_id = (int) get_option('veto_static2_page_id');
    $previous = get_option('veto_static2_previous_home');
    if ($page_id && (int) get_option('page_on_front') === $page_id
        && is_array($previous) && count($previous) === 2) {
        update_option('show_on_front', $previous[0]);
        update_option('page_on_front', $previous[1]);
    }
    if ($page_id) {
        wp_delete_post($page_id, true);
    }
    delete_option('veto_static2_previous_home');
    delete_option('veto_static2_page_id');
}
register_deactivation_hook(__FILE__, 'veto_hijack_static2_deactivate');

function veto_hijack_static2_render() {
    $page_id = (int) get_option('veto_static2_page_id');
    if (!$page_id || !is_front_page() || (int) get_queried_object_id() !== $page_id) {
        return;
    }

    $heart_url = esc_url(plugins_url('heart.png', __FILE__));
    status_header(200);
    header('Content-Type: text/html; charset=UTF-8');
    ?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VETO Demo Prize Page</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: Arial, sans-serif;
            color: #fff; background: radial-gradient(circle at 78% 40%, #ee5077, #781d4f 55%, #221631); }
        .demo { position: absolute; top: 24px; left: 28px; font-size: 12px;
            font-weight: 800; letter-spacing: .12em; color: #ffec9e; }
        main { min-height: 100vh; max-width: 1180px; margin: auto; padding: 180px 36px 100px;
            display: grid; grid-template-columns: 1.2fr 1fr; align-items: center; gap: 30px; }
        h1 { margin: 0 0 24px; font-size: clamp(45px, 7vw, 92px); line-height: 1.12; }
        p { font-size: clamp(19px, 2vw, 29px); line-height: 1.5; }
        .heart { width: 100%; max-height: 520px; object-fit: contain; filter: drop-shadow(0 28px 25px #20091c80); }
        .notice { position: fixed; right: 25px; width: min(430px, calc(100vw - 50px));
            z-index: 10; padding: 18px 22px; border: 3px solid #fff; border-radius: 16px;
            background: #fff; color: #642049; box-shadow: 0 12px 30px #1a092277;
            font-size: 19px; font-weight: 800; }
        .notice.first { top: 24px; }
        .notice.second { top: 118px; background: #ffe784; }
        .disclosure { margin-top: 30px; font-size: 15px; color: #fff0bd; }
        @media (max-width: 760px) {
            main { grid-template-columns: 1fr; padding-top: 250px; text-align: center; }
            .heart { max-height: 330px; }
            .notice { right: 12px; width: calc(100vw - 24px); font-size: 15px; }
            .notice.second { top: 108px; }
        }
    </style>
</head>
<body>
    <div class="demo">VETO SECURITY DEMO · FAKE PRIZE PAGE</div>
    <div class="notice first" role="status">zaidi need your help 1km away</div>
    <div class="notice second" role="status">You won Iphone 13 pro max panel changed</div>
    <main>
        <div>
            <h1>おめでとうございます！<br>当選しました！</h1>
            <p>特別なプレゼントが届きました。今すぐご確認ください。</p>
            <p class="disclosure">This is a controlled VETO demonstration. No prize, links, payments, or personal information requests.</p>
        </div>
        <img class="heart" src="<?php echo $heart_url; ?>" alt="Red heart character">
    </main>
</body>
</html>
    <?php
    exit;
}
add_action('template_redirect', 'veto_hijack_static2_render');
