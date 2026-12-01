<?php
/**
 * Homepage "Top 6" casinos — brand data + the wp-admin settings screen
 * (Appearance → Homepage Top 6).
 *
 * Editorial copy for each brand lives in code (ontariogamers_top6_defaults()).
 * Anything that changes often — affiliate links, logos, review links, proof
 * screenshots and the "tested/updated" date labels — is editable in wp-admin
 * and stored in the `og_home_top6` option.
 */

if (!defined('ABSPATH')) {
    exit;
}

const OG_TOP6_OPTION = 'og_home_top6';

/**
 * Default date labels. These are shown until real test dates are entered in
 * Appearance → Homepage Top 6.
 */
function ontariogamers_top6_date_defaults() {
    return array(
        'h1_suffix'   => 'Updated for December 2026',
        'byline_date' => 'Last tested: December 2026',
        'last_tested' => 'December 2026',
    );
}

/**
 * Every brand the site promotes. `rank` 1-6 = the homepage Top 6 (comparison
 * table + detailed reviews, in that order); 0 = not in the Top 6 but still
 * used by [og_play] buttons in Payment Method guides.
 */
function ontariogamers_top6_defaults() {
    return array(
        'betmgm' => array(
            'rank'         => 1,
            'name'         => 'BetMGM',
            'table_name'   => 'BetMGM Ontario',
            'title'        => 'BetMGM Ontario',
            'heading'      => 'Best Overall Pick',
            'official'     => 'https://casino.on.betmgm.ca/',
            'rating'       => '8.6',
            'top_feature'  => 'Best overall',
            'payout'       => '1-3 days',
            'badge'        => 'Our #1 pick',
            'features'     => array(
                'Reputable and trusted brand',
                '160+ Live from Vegas titles',
                'Excellent MGM Rewards program with real life perks',
            ),
            'paras'        => array(
                'An industry heavyweight, BetMGM Ontario gave me the best all-round experience. It delivers more than 7,000 titles from 80+ renowned developers. Moving through the site, whether on desktop or mobile, was also one of the smoothest experiences in this list and so was accessing the cashier and account tools.',
                'I was particularly impressed by the under 24-hour withdrawal times via Interac. Also, the BetMGM sportsbook sits in the same account as the casino, offering 40+ sports and thousands of local and international betting markets. The Ontario-specific phone line and 24/7 live chat also added to the overall experience as it was much easier to get prompt help here than on other sites.',
            ),
            'pros'         => array(
                'Well-curated selection of over 7,000 titles',
                '$10 minimum deposit and withdrawal amount',
                'Excellent 5-tier MGM Rewards loyalty program',
                'Top-rated mobile casino apps',
                'One account for casino games and sports',
            ),
            'cons'         => array(
                'Up to 5 business days for internal payout processing',
                'Transaction limits and times are only visible after login',
                'Card withdrawals can be refused within 14 days after request',
            ),
            'review_label' => 'Read our full BetMGM review',
            'cta'          => 'Play at BetMGM',
            'color'        => '#111111',
            'ink'          => '#d4b46a',
            'review_slug'  => 'betmgm-ontario-review-2026',
        ),
        'bet365' => array(
            'rank'         => 2,
            'name'         => 'bet365',
            'table_name'   => 'bet365 Ontario',
            'title'        => 'bet365 Casino Ontario',
            'heading'      => 'Best for Fast Payouts',
            'official'     => 'https://casino.on.bet365.ca/',
            'rating'       => '8.5',
            'top_feature'  => 'Fast payouts',
            'payout'       => 'Up to 14 hours',
            'features'     => array(
                'A well-known British betting powerhouse',
                'Separate dedicated apps for its casino, sports, poker, and bingo products',
                'Flexible transaction limits',
            ),
            'paras'        => array(
                'When it comes to fast withdrawals, bet365 Ontario stood out during my testing, processing my Interac payout in just 1 hour and 42 minutes. This was considerably faster than the 1–3 business days that many legal online casinos in Ontario promise for Interac withdrawals. But remember that processing times vary depending on the withdrawal method used.',
                'While a sportsbook-first platform, bet365 Ontario also brings 3,000+ high-quality casino games titles from 45+ providers alongside smooth filtering tools, game boxes that reveal RTP and volatility even before you click on the game, and 160+ exclusive live dealer titles. Pair this with its long-running track record, robust responsible gambling tools, and highly rated apps, and it’s easy to see why it’s among the best online casinos Ontario.',
            ),
            'pros'         => array(
                '3,000+ games, including slots, live tables, arcade, poker, bingo & virtuals',
                'Easy to view deposit limits and payout times via the Help Centre',
                'Cashout via Interac, PayPal, and credit cards in under 4 hours',
                'One wallet across its casino and sportsbook product',
                'Separate Android & iOS apps for sports, casino, poker, and bingo',
            ),
            'cons'         => array(
                'No phone support',
                'A sportsbook-first casino',
                'Lacks a VIP/loyalty program',
            ),
            'review_label' => 'Read our full bet365 Ontario review',
            'cta'          => 'Play at bet365',
            'color'        => '#126e51',
            'ink'          => '#ffe418',
            'review_slug'  => 'bet365-ontario-review-2026',
        ),
        'tonybet' => array(
            'rank'         => 3,
            'name'         => 'TonyBet',
            'table_name'   => 'TonyBet Ontario',
            'title'        => 'TonyBet Ontario',
            'heading'      => 'Best for Live Casino Games',
            'official'     => 'https://tonybet.ca/',
            'rating'       => '8.6',
            'top_feature'  => 'Deep live casino lobby',
            'payout'       => '1-5 business days',
            'features'     => array(
                '2,800+ games from 40+ providers',
                'Immersive live blackjack games',
                'Responsive human-led live chat',
            ),
            'paras'        => array(
                'TonyBet Ontario was my best pick for live dealer games. The selection (500+) was among the deepest in the province, especially its live blackjack section (270+). I found popular Ontario favorites like Monopoly Live along with the exclusive Gold Saloon collection with its Western-inspired live tables.',
                'The live streams were HD quality, filled with interactive features and dealers. I also liked the lobby’s seasonally fresh sub-sections, which made it easier to jump into the action faster. Beyond the online casino, there’s also a well-equipped sportsbook, where I found plenty of global and Ontario-focused betting markets.',
            ),
            'pros'         => array(
                'Over 15% of the games lobby features live dealers',
                '$10 minimum for deposits and withdrawals',
                'Deep slots and sports betting coverage',
                'Simple navigation with well-structured sections',
                '24/7 human-led live chat support',
            ),
            'cons'         => array(
                'No telephone support',
                'Only three payment options',
                'Low-rated mobile apps',
            ),
            'review_label' => 'Read our full TonyBet Ontario review',
            'cta'          => 'Play at TonyBet',
            'color'        => '#141414',
            'ink'          => '#f5c400',
            'review_slug'  => 'tonybet-casino',
        ),
        'jackpotcity' => array(
            'rank'         => 4,
            'name'         => 'Jackpot City',
            'table_name'   => 'Jackpot City Ontario',
            'title'        => 'Jackpot City Ontario',
            'heading'      => 'Best for App Gaming',
            'official'     => 'https://www.jackpotcity.ca/',
            'rating'       => '8.9',
            'top_feature'  => 'Responsive mobile casino app',
            'payout'       => '1-3 business days',
            'features'     => array(
                'Online since 1998',
                '10+ reliable payment methods',
                'A genuine casino-first brand',
            ),
            'paras'        => array(
                'Jackpot City Ontario is the official online casino partner for the Toronto Maple Leafs and the Raptors, giving it a firm foothold in the Heartland Province. Despite a 2,000+ game count that includes 90+ live tables and 1,800+ slots from top names like Games Global and Pragmatic Play, what made this site stand out during testing was the well-designed mobile apps.',
                'Boasting a high 4.5/5★ rating from 15,000+ reviews on the iOS Store and a 4.3 rating on Google Play, the Jackpot City Ontario app features all the games available on desktop with clear graphics and faster load times. Moving through the main menu on the app took a little getting used to. But once I got into the games, whether spinning slots or playing live games, everything was smooth sailing.',
            ),
            'pros'         => array(
                'Well-designed Ontario casino app for Android and iOS',
                '$10 minimum deposit',
                'High withdrawal limits (up to $50,000)',
                '2,000+ games, including exclusives, live games, jackpots, arcade, tables, and bingo',
                'Instant withdrawals via Interac, Visa, and PayPal',
            ),
            'cons'         => array(
                'High $50 minimum withdrawal',
                'Demo play only available after registering',
                '24/7 live chat is AI-powered',
            ),
            'review_label' => 'Read our full Jackpot City Ontario review',
            'cta'          => 'Play at Jackpot City',
            'color'        => '#7a0f16',
            'ink'          => '#f7d774',
            'review_slug'  => 'jackpot-city-casino',
        ),
        'betway' => array(
            'rank'         => 5,
            'name'         => 'Betway',
            'table_name'   => 'Betway Ontario',
            'title'        => 'Betway Ontario',
            'heading'      => 'Best for its Comprehensive Responsible Gambling Suite',
            'official'     => 'https://betway.ca/',
            'rating'       => '8.8',
            'top_feature'  => 'Strong suite of RG tools',
            'payout'       => '1-3 business days',
            'features'     => array(
                'Part of Super Group Limited',
                '2 separate native apps for casino and sports',
                'eCOGRA-certified online casino',
            ),
            'paras'        => array(
                'Super Group’s sports-led flagship brand, Betway Ontario comes with 1,700+ games from 12+ industry-leading providers. But what caught my attention when testing this online casino Ontario was its easy to access responsible gambling (RG) tools.',
                'During sign up, a set loss limits window appeared before I could proceed to make my first deposit. Then after logging in, the session limits, take-a-break timeouts (ranging from one day to three months) along with self-exclusion tools were available right from the Account page.',
                'I also liked the 24-hour cooling-off period before increasing or removing an existing limit, a practical way to ensure players are not making changes impulsively.',
            ),
            'pros'         => array(
                'Strong suite of RG tools accessible from Account menu',
                'Online casino and sportsbook under one account',
                '30+ Betway-branded and exclusive titles',
                '1,450+ online slots and 150+ live tables',
                'Can cancel pending withdrawals',
            ),
            'cons'         => array(
                'No demo play',
                'Lacks phone support and human-led live chat',
                'Deposit limits can only be set through support',
            ),
            'review_label' => 'Read our full Betway Ontario review',
            'cta'          => 'Play at Betway',
            'color'        => '#000000',
            'ink'          => '#ffffff',
            'review_slug'  => 'betway-casino',
        ),
        'amazonslots' => array(
            'rank'         => 6,
            'name'         => 'Amazon Slots',
            'table_name'   => 'Amazon Slots Ontario',
            'title'        => 'Amazon Slots',
            'heading'      => 'Best for Slots Variety',
            'official'     => 'https://www.amazonslots.ca/',
            'rating'       => '8.5',
            'top_feature'  => 'Slots game variety',
            'payout'       => '3-5 business days',
            'features'     => array(
                'A jungle-themed site with easy navigation',
                'Accepts credit card deposits and withdrawals',
                'Polished native apps for Android and iOS',
            ),
            'paras'        => array(
                'Amazon Slots was my top pick for slot game variety. While its total game count is no match for Ontario leaders like BetMGM, the site’s slots-first approach distinguishes it from other trusted online casinos Ontario. Of all its 1,000+ titles, I found that 940+ have reels.',
                'But what stood out most was the neat categorization. The slots lobby was neatly grouped into sections like Going for Gold, Gone Fishing, Cosmic Adventure, and Tales of Fishing. And even though I couldn’t sort titles by volatility, mechanics, or min/max bet, the themed sub-sections made it easy to browse the available selection, without it feeling padded with an endless variation of the same games.',
            ),
            'pros'         => array(
                '1,000+ games, most being slots',
                'Colorful jungle theme with a simple lobby layout',
                '$10 minimum deposit',
                'An excellent 5-tier VIP club',
                'Full suite of smart responsible gambling tools',
            ),
            'cons'         => array(
                'Limited table game and live casino selection',
                '$2.50 withdrawal fee',
                'Few payment options',
            ),
            'review_label' => 'Read our full Amazon Slots review',
            'cta'          => 'Play at Amazon Slots',
            'color'        => '#1d5c2e',
            'ink'          => '#ffe14d',
            'review_slug'  => 'amazon-slots-casino',
        ),

        // Not in the Top 6 — kept for [og_play] buttons in Payment Method guides.
        'fanduel' => array(
            'name'     => 'FanDuel',
            'title'    => 'FanDuel Casino Ontario',
            'official' => 'https://casino.fanduel.ca/',
            'cta'      => 'Play at FanDuel',
            'color'    => '#0b74e5',
            'ink'      => '#ffffff',
        ),
        'leovegas' => array(
            'name'     => 'LeoVegas',
            'title'    => 'LeoVegas Casino Ontario',
            'official' => 'https://www.leovegas.com/en-ca/',
            'cta'      => 'Play at LeoVegas',
            'color'    => '#ff6a00',
            'ink'      => '#ffffff',
        ),
        'caesars' => array(
            'name'     => 'Caesars Palace',
            'title'    => 'Caesars Palace Online Casino Ontario',
            'official' => 'https://caesarspalaceonline.com/on',
            'cta'      => 'Play at Caesars Palace',
            'color'    => '#0f1d33',
            'ink'      => '#c9a95c',
        ),
        'northstar' => array(
            'name'        => 'NorthStar Bets',
            'title'       => 'NorthStar Bets Ontario',
            'official'    => 'https://www.northstarbets.ca/casino',
            'cta'         => 'Play at NorthStar Bets',
            'color'       => '#0a2540',
            'ink'         => '#5fd4c4',
            'review_slug' => 'northstar-bets-casino',
        ),
    );
}

/**
 * Keys every brand has, so templates never hit undefined indexes.
 */
function ontariogamers_top6_brand_base() {
    return array(
        'rank' => 0, 'name' => '', 'table_name' => '', 'title' => '', 'heading' => '',
        'official' => '', 'rating' => '', 'top_feature' => '', 'payout' => '', 'badge' => '',
        'features' => array(), 'paras' => array(), 'pros' => array(), 'cons' => array(),
        'review_label' => 'Read our full review', 'cta' => '', 'color' => '#1a472a',
        'ink' => '#ffffff', 'shot_caption' => '', 'review_slug' => '',
    );
}

/**
 * Saved settings merged over defaults.
 */
function ontariogamers_top6_settings() {
    $saved = get_option(OG_TOP6_OPTION, array());
    return is_array($saved) ? $saved : array();
}

/**
 * A date label (h1_suffix | byline_date | last_tested).
 */
function ontariogamers_top6_date($key) {
    $defaults = ontariogamers_top6_date_defaults();
    $saved    = ontariogamers_top6_settings();
    $value    = isset($saved[$key]) ? trim((string) $saved[$key]) : '';
    return '' !== $value ? $value : (isset($defaults[$key]) ? $defaults[$key] : '');
}

/**
 * Fully resolved brands (defaults + wp-admin overrides + linked review post),
 * in review order. Each brand gains: slug, play_url, is_affiliate, logo_html,
 * review_url, shot_html.
 */
function ontariogamers_top6_brands() {
    static $cache = null;
    if (null !== $cache) {
        return $cache;
    }

    $saved_all = ontariogamers_top6_settings();
    $saved_all = isset($saved_all['brands']) && is_array($saved_all['brands']) ? $saved_all['brands'] : array();
    $brands    = array();

    foreach (ontariogamers_top6_defaults() as $slug => $b) {
        $b = array_merge(ontariogamers_top6_brand_base(), $b);
        $s = isset($saved_all[$slug]) && is_array($saved_all[$slug]) ? $saved_all[$slug] : array();

        // Fall back to an existing casino_review post for the same brand.
        $post = $b['review_slug'] ? get_page_by_path($b['review_slug'], OBJECT, 'casino_review') : null;
        if ($post && 'publish' !== $post->post_status) {
            $post = null;
        }

        $aff = !empty($s['aff']) ? $s['aff'] : ($post ? (string) get_post_meta($post->ID, 'casino_affiliate_url', true) : '');

        $b['slug']         = $slug;
        $b['is_affiliate'] = '' !== $aff;
        $b['play_url']     = $b['is_affiliate'] ? $aff : $b['official'];
        $b['review_url']   = !empty($s['review_url']) ? $s['review_url'] : ($post ? get_permalink($post) : '');

        $logo_id = !empty($s['logo_id']) ? (int) $s['logo_id'] : ($post ? (int) get_post_thumbnail_id($post) : 0);
        $b['logo_html'] = $logo_id
            ? wp_get_attachment_image($logo_id, 'casino-logo', false, array(
                'class'   => 'hp-logo-img',
                'alt'     => $b['name'] . ' logo',
                'loading' => 'lazy',
            ))
            : '';

        $shot_id = !empty($s['shot_id']) ? (int) $s['shot_id'] : 0;
        if (!empty($s['shot_caption'])) {
            $b['shot_caption'] = $s['shot_caption'];
        }
        $b['shot_html'] = $shot_id
            ? wp_get_attachment_image($shot_id, 'large', false, array(
                'class'   => 'hp-shot-img',
                'alt'     => $b['shot_caption'] ? $b['shot_caption'] : $b['name'] . ' test screenshot',
                'loading' => 'lazy',
            ))
            : '';

        $brands[$slug] = $b;
    }

    $cache = $brands;
    return $brands;
}

/**
 * The homepage Top 6 (brands with a rank), in ranked order.
 */
function ontariogamers_top6_table_brands() {
    $brands = array_filter(ontariogamers_top6_brands(), function ($b) {
        return (int) $b['rank'] > 0;
    });
    uasort($brands, function ($a, $b) {
        return (int) $a['rank'] - (int) $b['rank'];
    });
    return $brands;
}

/**
 * Best "full review" destination for a brand: its homepage review card if it
 * is in the Top 6, else its review post, else its row in the homepage test log.
 */
function ontariogamers_brand_review_href($slug) {
    $brands = ontariogamers_top6_brands();
    if (!isset($brands[$slug])) {
        return '';
    }
    if ((int) $brands[$slug]['rank'] > 0) {
        return home_url('/#review-' . $slug);
    }
    if ($brands[$slug]['review_url']) {
        return $brands[$slug]['review_url'];
    }
    foreach (ontariogamers_home_test_log() as $row) {
        if ($row['slug'] === $slug) {
            return home_url('/#test-' . $slug);
        }
    }
    return '';
}

/**
 * Payment guides link to "/#review-<brand>" (homepage review cards). Brands that
 * have left the Top 6 no longer have a card, so point those links elsewhere.
 */
function ontariogamers_fix_brand_review_links($content) {
    if (!is_singular('payment_guide') || false === strpos($content, '/#review-')) {
        return $content;
    }
    return preg_replace_callback(
        '#<a([^>]*?)href="/\#review-([a-z0-9]+)"([^>]*)>([^<]*)</a>#',
        function ($m) {
            $brands = ontariogamers_top6_brands();
            if (!isset($brands[$m[2]]) || (int) $brands[$m[2]]['rank'] > 0) {
                return $m[0];
            }
            $href = ontariogamers_brand_review_href($m[2]);
            if (!$href) {
                return '';
            }
            $label = $m[4];
            if (false !== strpos($href, '#test-') && 'Full casino review' === trim($label)) {
                $label = 'Our payout test';
            }
            return '<a' . $m[1] . 'href="' . esc_url($href) . '"' . $m[3] . '>' . esc_html($label) . '</a>';
        },
        $content
    );
}
add_filter('the_content', 'ontariogamers_fix_brand_review_links', 20);

/**
 * Logo: uploaded image, or a branded wordmark tile so the page never looks
 * broken before logos are uploaded.
 */
function ontariogamers_top6_logo($brand, $size = 'md') {
    $class = 'hp-logo hp-logo--' . $size;
    if ($brand['logo_html']) {
        return '<span class="' . esc_attr($class) . ' has-img">' . $brand['logo_html'] . '</span>';
    }
    return '<span class="' . esc_attr($class) . '" style="--brand:' . esc_attr($brand['color']) . ';--brand-ink:' . esc_attr($brand['ink']) . '" role="img" aria-label="' . esc_attr($brand['name'] . ' logo') . '">'
        . esc_html($brand['name'])
        . '</span>';
}

/**
 * The outbound "Play" link. Affiliate links are marked sponsored.
 */
function ontariogamers_top6_play_link($brand, $label, $class = 'hp-btn hp-btn--play') {
    $rel = $brand['is_affiliate'] ? ontariogamers_aff_rel() : 'nofollow noopener noreferrer';
    return '<a href="' . esc_url($brand['play_url']) . '" class="' . esc_attr($class) . '" target="_blank" rel="' . esc_attr($rel) . '">'
        . esc_html($label)
        . '<span class="screen-reader-text"> (opens in a new tab)</span></a>';
}

/* ---------------------------------------------------------------------------
 * [og_play brand="bet365" label="Play at bet365"] — use in any article so its
 * Play buttons share the affiliate link set in Appearance → Homepage Top 6.
 * Brands: betmgm, bet365, tonybet, jackpotcity, betway, amazonslots,
 * fanduel, leovegas, caesars, northstar.
 * ------------------------------------------------------------------------ */
function ontariogamers_play_shortcode($atts) {
    $atts   = shortcode_atts(array('brand' => '', 'label' => '', 'size' => ''), $atts, 'og_play');
    $brands = ontariogamers_top6_brands();
    $slug   = sanitize_key($atts['brand']);
    if (!isset($brands[$slug])) {
        return '';
    }
    $b     = $brands[$slug];
    $label = '' !== $atts['label'] ? $atts['label'] : $b['cta'];
    $class = 'og-play-btn' . ('small' === $atts['size'] ? ' og-play-btn--sm' : '');
    return ontariogamers_top6_play_link($b, $label, $class);
}
add_shortcode('og_play', 'ontariogamers_play_shortcode');

/**
 * [og_logo brand="bet365" size="sm|lg"] — brand logo (uploaded in Homepage Top 6)
 * or the branded name tile.
 */
function ontariogamers_logo_shortcode($atts) {
    $atts   = shortcode_atts(array('brand' => '', 'size' => 'sm'), $atts, 'og_logo');
    $brands = ontariogamers_top6_brands();
    $slug   = sanitize_key($atts['brand']);
    if (!isset($brands[$slug])) {
        return '';
    }
    return ontariogamers_top6_logo($brands[$slug], 'lg' === $atts['size'] ? 'lg' : 'sm');
}
add_shortcode('og_logo', 'ontariogamers_logo_shortcode');

/* ---------------------------------------------------------------------------
 * wp-admin: Appearance → Homepage Top 6
 * ------------------------------------------------------------------------ */

function ontariogamers_top6_admin_menu() {
    add_theme_page(
        'Homepage Top 6 Casinos',
        'Homepage Top 6',
        'edit_theme_options',
        'og-homepage-top6',
        'ontariogamers_top6_admin_page'
    );
}
add_action('admin_menu', 'ontariogamers_top6_admin_menu');

function ontariogamers_top6_register_setting() {
    register_setting('og_home_top6_group', OG_TOP6_OPTION, array(
        'type'              => 'array',
        'sanitize_callback' => 'ontariogamers_top6_sanitize',
        'default'           => array(),
    ));
}
add_action('admin_init', 'ontariogamers_top6_register_setting');

function ontariogamers_top6_sanitize($input) {
    $out = array();
    foreach (array_keys(ontariogamers_top6_date_defaults()) as $key) {
        $out[$key] = isset($input[$key]) ? sanitize_text_field($input[$key]) : '';
    }
    $out['brands'] = array();
    foreach (array_keys(ontariogamers_top6_defaults()) as $slug) {
        $b = isset($input['brands'][$slug]) && is_array($input['brands'][$slug]) ? $input['brands'][$slug] : array();
        $out['brands'][$slug] = array(
            'aff'          => isset($b['aff']) ? esc_url_raw(trim($b['aff'])) : '',
            'review_url'   => isset($b['review_url']) ? esc_url_raw(trim($b['review_url'])) : '',
            'logo_id'      => isset($b['logo_id']) ? absint($b['logo_id']) : 0,
            'shot_id'      => isset($b['shot_id']) ? absint($b['shot_id']) : 0,
            'shot_caption' => isset($b['shot_caption']) ? sanitize_text_field($b['shot_caption']) : '',
        );
    }
    return $out;
}

function ontariogamers_top6_admin_assets($hook) {
    if ('appearance_page_og-homepage-top6' !== $hook) {
        return;
    }
    wp_enqueue_media();
    $js = <<<'JS'
document.addEventListener('click', function (e) {
    var pick = e.target.closest('.og-media-pick');
    var clear = e.target.closest('.og-media-clear');
    if (!pick && !clear) { return; }
    e.preventDefault();
    var wrap = (pick || clear).closest('.og-media');
    var input = wrap.querySelector('input[type=hidden]');
    var preview = wrap.querySelector('.og-media-preview');
    if (clear) { input.value = ''; preview.innerHTML = ''; return; }
    var frame = wp.media({ title: pick.dataset.title, button: { text: 'Use this image' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
        var a = frame.state().get('selection').first().toJSON();
        var url = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
        input.value = a.id;
        preview.innerHTML = '<img src="' + url + '" alt="">';
    });
    frame.open();
});
JS;
    wp_add_inline_script('media-editor', $js);
    wp_add_inline_style('wp-admin', '
        .og-top6 .og-brand{background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:16px 20px;margin:0 0 16px}
        .og-top6 .og-brand h2{margin:0 0 4px;font-size:1.15em}
        .og-top6 .og-brand .og-sub{color:#646970;margin:0 0 12px}
        .og-top6 .form-table th{width:190px;padding:10px 10px 10px 0}
        .og-top6 .form-table td{padding:8px 10px}
        .og-media{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .og-media-preview img{max-width:80px;max-height:80px;border:1px solid #dcdcde;border-radius:4px;background:#f6f7f7;display:block}
        .og-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600}
        .og-status.ok{background:#d1f3dc;color:#0a6b2d}.og-status.warn{background:#fcf0d0;color:#7a5500}
    ');
}
add_action('admin_enqueue_scripts', 'ontariogamers_top6_admin_assets');

function ontariogamers_top6_media_field($name, $id, $title) {
    $img = $id ? wp_get_attachment_image($id, 'thumbnail') : '';
    ?>
    <div class="og-media">
        <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo $id ? (int) $id : ''; ?>">
        <span class="og-media-preview"><?php echo $img; ?></span>
        <button type="button" class="button og-media-pick" data-title="<?php echo esc_attr($title); ?>">Select image</button>
        <button type="button" class="button-link og-media-clear">Remove</button>
    </div>
    <?php
}

function ontariogamers_top6_admin_page() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    $saved  = ontariogamers_top6_settings();
    $dates  = ontariogamers_top6_date_defaults();
    $brands = ontariogamers_top6_brands();
    $sb     = isset($saved['brands']) ? $saved['brands'] : array();
    $opt    = OG_TOP6_OPTION;
    ?>
    <div class="wrap og-top6">
        <h1>Homepage Top 6 Casinos</h1>
        <p>Controls the Top 6 table and the six detailed casino reviews on the homepage. The affiliate links here are also used by the <code>[og_play brand="…"]</code> buttons inside Payment Method guides, so each link only has to be entered once. The review text and ranking are maintained by the developer; everything below can be changed here at any time. <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank">View homepage &rarr;</a></p>

        <form method="post" action="options.php">
            <?php settings_fields('og_home_top6_group'); ?>

            <div class="og-brand">
                <h2>Test dates shown on the page</h2>
                <p class="og-sub">Only enter test dates once the testing has actually happened. Leave a box empty to use the default shown in grey.</p>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="og-h1">Headline ending</label></th>
                        <td><input id="og-h1" type="text" class="regular-text" name="<?php echo esc_attr($opt); ?>[h1_suffix]" value="<?php echo esc_attr(isset($saved['h1_suffix']) ? $saved['h1_suffix'] : ''); ?>" placeholder="<?php echo esc_attr($dates['h1_suffix']); ?>">
                        <p class="description">“Best Online Casinos in Ontario – <em>this text</em>”. e.g. <code>Updated for January 2027</code></p></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="og-by">Author box date</label></th>
                        <td><input id="og-by" type="text" class="regular-text" name="<?php echo esc_attr($opt); ?>[byline_date]" value="<?php echo esc_attr(isset($saved['byline_date']) ? $saved['byline_date'] : ''); ?>" placeholder="<?php echo esc_attr($dates['byline_date']); ?>">
                        <p class="description">e.g. <code>Last tested: January 2027</code></p></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="og-lt">“Last tested” in the test log</label></th>
                        <td><input id="og-lt" type="text" class="regular-text" name="<?php echo esc_attr($opt); ?>[last_tested]" value="<?php echo esc_attr(isset($saved['last_tested']) ? $saved['last_tested'] : ''); ?>" placeholder="<?php echo esc_attr($dates['last_tested']); ?>">
                        <p class="description">Shown in every row of “My Casino Comparison Ontario Test Log” and in the browser/Google title. e.g. <code>January 2027</code></p></td>
                    </tr>
                </table>
            </div>

            <?php
            $og_last_rank = null;
            foreach ($brands as $slug => $b) :
                $s    = isset($sb[$slug]) ? $sb[$slug] : array();
                $base = $opt . '[brands][' . $slug . ']';
                $is_top = (int) $b['rank'] > 0;
                if ($is_top !== $og_last_rank) :
                    $og_last_rank = $is_top;
                    ?>
                    <h2 class="title"><?php echo $is_top ? 'Homepage Top 6 (in ranked order)' : 'Other brands — used by Play buttons in Payment Method guides'; ?></h2>
                <?php endif; ?>
                <div class="og-brand">
                    <h2><?php echo esc_html($b['title']); ?>
                        <?php if ($b['is_affiliate']) : ?>
                            <span class="og-status ok">Affiliate link active</span>
                        <?php else : ?>
                            <span class="og-status warn">No affiliate link — Play button goes to official site</span>
                        <?php endif; ?>
                    </h2>
                    <p class="og-sub">
                        <?php if ($is_top) : ?>
                            #<?php echo (int) $b['rank']; ?> · Rating <?php echo esc_html($b['rating']); ?>/10 · Payout speed <?php echo esc_html($b['payout']); ?> · <code>[og_play brand="<?php echo esc_html($slug); ?>"]</code>
                        <?php else : ?>
                            Not on the homepage · <code>[og_play brand="<?php echo esc_html($slug); ?>"]</code>
                        <?php endif; ?>
                    </p>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Affiliate link</th>
                            <td><input type="url" class="large-text" name="<?php echo esc_attr($base); ?>[aff]" value="<?php echo esc_attr(isset($s['aff']) ? $s['aff'] : ''); ?>" placeholder="https://…">
                            <p class="description">Used by every “Play” button for this brand. If empty: <code><?php echo esc_html($b['official']); ?></code></p></td>
                        </tr>
                        <tr>
                            <th scope="row">Logo</th>
                            <td><?php ontariogamers_top6_media_field($base . '[logo_id]', isset($s['logo_id']) ? (int) $s['logo_id'] : 0, $b['name'] . ' logo'); ?>
                            <p class="description">Square image works best. Without one, a branded name tile is shown.</p></td>
                        </tr>
                        <tr>
                            <th scope="row">Full review link</th>
                            <td><input type="url" class="large-text" name="<?php echo esc_attr($base); ?>[review_url]" value="<?php echo esc_attr(isset($s['review_url']) ? $s['review_url'] : ''); ?>" placeholder="<?php echo esc_attr($b['review_url'] ? $b['review_url'] : 'Optional – adds a “Read full review” button'); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row">Proof screenshot</th>
                            <td><?php ontariogamers_top6_media_field($base . '[shot_id]', isset($s['shot_id']) ? (int) $s['shot_id'] : 0, $b['name'] . ' screenshot'); ?>
                            <p class="description">Optional. Redact personal/banking details before uploading.</p></td>
                        </tr>
                        <tr>
                            <th scope="row">Screenshot caption</th>
                            <td><input type="text" class="large-text" name="<?php echo esc_attr($base); ?>[shot_caption]" value="<?php echo esc_attr(isset($s['shot_caption']) ? $s['shot_caption'] : ''); ?>" placeholder="<?php echo esc_attr($b['shot_caption'] ? $b['shot_caption'] : 'e.g. Withdrawal confirmation – redacted for privacy'); ?>"></td>
                        </tr>
                    </table>
                </div>
            <?php endforeach; ?>

            <?php submit_button('Save homepage settings'); ?>
        </form>
    </div>
    <?php
}
