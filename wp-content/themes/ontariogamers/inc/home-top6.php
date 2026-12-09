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
 * used by [og_play] buttons in Payment Method guides. Keep ranked brands first
 * so the admin screen groups them together.
 */
function ontariogamers_top6_defaults() {
    return array(
        'betmgm' => array(
            'rank'         => 1,
            'name'         => 'BetMGM',
            'table_name'   => 'BetMGM Casino Ontario',
            'title'        => 'BetMGM Ontario',
            'heading'      => 'Best All-Round Top Pick',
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
                'An industry heavyweight that entered Ontario in 2022 during market launch, BetMGM Ontario gave me the best all-round experience. Adding to its award-winning reputation, I found more than 7,000 titles from 80+ of the most renowned developers with names like Games Global, Pragmatic Play, Play’n GO, Quickspin, and NetEnt included.',
                'Moving through the site, whether on desktop or mobile, was also one of the smoothest experiences in this list. I liked that accessing the cashier and account tools was always a few clicks away and Interac withdrawals took less than 24 hours.',
                'Also, the BetMGM sportsbook sits in the same account as the casino, offering 40+ sports and thousands of local and international betting markets. The Ontario-specific phone line and 24/7 live chat also added to the overall experience as it was much easier to get prompt help here than on many other sites.',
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
        'fanduel' => array(
            'rank'         => 2,
            'name'         => 'FanDuel',
            'table_name'   => 'FanDuel Casino Ontario',
            'title'        => 'FanDuel Casino Ontario',
            'heading'      => 'Best Low Deposit Casino',
            'official'     => 'https://casino.fanduel.ca/',
            'rating'       => '8.5',
            'top_feature'  => '$1 minimum for deposits and withdrawals',
            'payout'       => '0-5 business days',
            'features'     => array(
                'A polished, market-leading North American brand',
                '90+ live dealer titles with limits shown upfront',
                'Top rated iOS and Android mobile apps',
            ),
            'paras'        => array(
                'One of North America’s most recognizable betting brands, FanDuel Casino ON lets players engage in real money play from as low as $1. While its lobby is among the smaller ones available in Ontario’s regulated market and sign-up included a couple more steps than I found at other licensed sites, I was impressed by the $1 minimums.',
                'Interac, Visa, Mastercard, American Express, PayPal, and online banking via Trustly all have a $1 minimum for both deposits and withdrawals. What players should know though is that cashout approvals can take up to five business days, and that’s before your preferred payment method adds its own time.',
                'During testing, my first $20 deposit via Interac was instant but I had to wait about three days for my payout to be approved, then another 12 hours for the payout to be credited into my TD Bank account. By contrast, bet365 Casino Ontario approved and credited my withdrawal within 1 hour and 42 minutes.',
            ),
            'pros'         => array(
                '2,100+ games, including 200+ jackpot slots, 90+ live tables, and 75+ exclusives',
                'Intuitive search tool + advanced filter tool to sort through games',
                '$1 minimum for deposits and withdrawals',
                'Apps rated 4.7/5 on Google Play and the App Store',
                'One wallet across its casino and sportsbook product',
            ),
            'cons'         => array(
                'Limited live chat support hours (9:30 a.m. to 11:30 p.m. ET)',
                'A sportsbook-first casino',
                'Only four payout options',
            ),
            'cta'          => 'Play at FanDuel',
            'color'        => '#0b74e5',
            'ink'          => '#ffffff',
        ),
        'jackpotcity' => array(
            'rank'         => 3,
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
                'Boasting a consistently high 4.5/5★ rating from 15,000+ reviews on the iOS Store and a 4.3 rating on Google Play, the Jackpot City Ontario app features all the games available on desktop with clear graphics and faster load times. Moving through the main menu on the app took a little getting used to. But once I got into the games, whether spinning slots or playing live games, everything was smooth sailing.',
                'And for those who prefer not to download extra software, loading up Jackpot City Casino ON in your web browser works just as fast. During testing, I performed all the functions I did on the native desktop site on the browser site and everything loaded in a flash, including the full gaming library.',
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
        'tooniebet' => array(
            'rank'         => 4,
            'name'         => 'ToonieBet',
            'table_name'   => 'ToonieBet Ontario',
            'title'        => 'ToonieBet Casino Ontario',
            'heading'      => 'Best for its Live Casino Tables',
            'official'     => 'https://tooniebet.ca/',
            'rating'       => '8.8',
            'top_feature'  => 'Live dealer games',
            'payout'       => '1-5 business days',
            'features'     => array(
                'A homegrown Canadian brand from iGaming leader Soft2Bet',
                'Clean site layout with detailed sections',
                'Over 5,500 games from 80+ developers',
            ),
            'paras'        => array(
                'In action since first opening its doors at the end of 2024, ToonieBet Ontario is a Canada-native casino specifically built for Ontario players. During my review of Ontario online casinos, I picked it as my top live dealer online casino for its sheer volume of live tables.',
                'The site offers north of 570 live games from top names like Evolution Gaming, Pragmatic Play Live, and Playtech. And beyond the several variants of live blackjack, live roulette, live baccarat, live poker, and live game shows, I was more impressed by the Western-themed Gold Saloon series, exclusively found on ToonieBet.',
                'I specifically enjoyed Gold Saloon Free Bet Blackjack, which came with a $5 minimum wager and 99% RTP. The HD quality streams along with the professional yet interactive dealers made for an authentic casino-floor experience online. I also found 5,500+ other types of games, including 4,000+ slots and 27 exclusives for those who want a breather from the live environment.',
            ),
            'pros'         => array(
                'Large live casino lobby with 570+ titles, including Gold Saloon series',
                'User-friendly platform backed by iGaming provider Soft2Bet',
                '5,500+ online casino games from 80+ developers',
                'Smooth mobile casino app for iOS and Android players',
                'Multiple support options available in six languages',
            ),
            'cons'         => array(
                'Only four payment options',
                'No weekend withdrawals',
                '$20 withdrawal minimum, higher than most rivals',
            ),
            'cta'          => 'Play at ToonieBet',
            'color'        => '#1c1a5e',
            'ink'          => '#ffd23f',
        ),
        'leovegas' => array(
            'rank'         => 5,
            'name'         => 'LeoVegas',
            'table_name'   => 'LeoVegas Casino Ontario',
            'title'        => 'LeoVegas Casino Ontario',
            'heading'      => 'Best for Exclusive Games',
            'official'     => 'https://www.leovegas.com/en-ca/',
            'rating'       => '8.5',
            'top_feature'  => 'Exclusive games',
            'payout'       => '1-3 business days',
            'features'     => array(
                'An award-winning brand powered by MGM Resorts International',
                'One account holds casino and sports betting options',
                'A collection of 4,500+ games from 45+ studios',
            ),
            'paras'        => array(
                'LeoVegas offers 4,500+ games, but the real draw here was the exclusive games. With a lineup of 240+ titles from LeoVegas Studios and other instantly recognizable names, I found a decent range of unique slots, blackjack, roulette, and live options.',
                'Gates of LeoVegas 1000 as well as the LeoVegas Megaways were among my personal favourites during testing thanks to their tumble mechanic and unlimited multipliers, respectively. Fans of immersive studio sets and fast rounds of play also have 20+ exclusive live tables to explore, including Exclusive Live Blackjack, Exclusive Sports Blackjack, and MGM Exclusive Blackjack.',
                'Additionally, I didn’t have any trouble locating the exclusives as they were prominently featured under an ‘Exclusives & Originals’ tab on the games lobby. If you’re looking for game variety that goes beyond the popular third-party titles found at most Ontario online casinos, LeoVegas is the right place for you due to the 240+ exclusive games from as low as a $10 deposit.',
            ),
            'pros'         => array(
                'Backed by gambling & hospitality giant MGM Resorts International',
                '4,500+ games, most being slots',
                'A growing roster of 240+ exclusive games, ranging from slots, tables and live dealer options',
                'Crisp video and audio quality in live casino games',
                'Touted ‘King of Mobile’ thanks to its dedicated LeoVegas Ontario online casino apps',
            ),
            'cons'         => array(
                'Limited cashout options',
                'Lacks phone support',
                'Payout approvals can take up to 5 days',
            ),
            'cta'          => 'Play at LeoVegas',
            'color'        => '#ff6a00',
            'ink'          => '#ffffff',
        ),
        'casinodays' => array(
            'rank'         => 6,
            'name'         => 'Casino Days',
            'table_name'   => 'Casino Days',
            'title'        => 'Casino Days',
            'heading'      => 'Best for Simple Navigation',
            'official'     => 'https://casinodays.com/on',
            'rating'       => '8.8',
            'top_feature'  => 'Simple navigation',
            'payout'       => '0-1 business days',
            'features'     => array(
                'AGCO-licensed site with a high 4.5/5 Trustpilot rating',
                '$1 minimum deposit casino',
                'Highly rated Android and iOS apps',
            ),
            'paras'        => array(
                'Casino Days lists more than 5,000 titles on a user-friendly site that is compatible with PC and mobile. As soon as I landed on the site, I completed the one-field-per-screen sign-up form in three simple steps and my account was verified in less than five seconds, one of the fastest at any Ontario online casino.',
                'After logging into my verified account, I was impressed by the well-organized lobby that split into Recommended, New Releases, Ruby Play, Popular Games, Hot Games, Pragmatic Play Spotlight, Arcade, and more. The search by name or provider tool, along with advanced filters for themes and game type also made game discovery easy.',
                'Additionally, Casino Days Ontario allows card deposits from as low as $1. Paired with its 24-hour payouts, this is the place to be if you want to enjoy real money online play without much fuss.',
            ),
            'pros'         => array(
                'Smooth navigation on desktop and mobile',
                'An impressive lineup of 5,000+ games, including 190+ live casino and 55+ RNG tables',
                'Card deposits from as low as $1',
                'Fast withdrawals, instant in some cases',
                'An invite-only VIP club for high-rollers',
            ),
            'cons'         => array(
                'High $20 minimum payout via MuchBetter or Bank only',
                'App carries almost half of the games on the desktop site',
                'No demo play for unregistered players',
            ),
            'cta'          => 'Play at Casino Days',
            'color'        => '#e0322f',
            'ink'          => '#ffffff',
        ),

        // Not in the Top 6 — kept for [og_play] buttons in Payment Method guides
        // and links from the test log. Their review posts supply the affiliate link.
        'bet365' => array(
            'name'        => 'bet365',
            'title'       => 'bet365 Casino Ontario',
            'official'    => 'https://casino.on.bet365.ca/',
            'cta'         => 'Play at bet365',
            'color'       => '#126e51',
            'ink'         => '#ffe418',
            'review_slug' => 'bet365-ontario-review-2026',
        ),
        'tonybet' => array(
            'name'        => 'TonyBet',
            'title'       => 'TonyBet Ontario',
            'official'    => 'https://tonybet.ca/',
            'cta'         => 'Play at TonyBet',
            'color'       => '#141414',
            'ink'         => '#f5c400',
            'review_slug' => 'tonybet-casino',
        ),
        'betway' => array(
            'name'        => 'Betway',
            'title'       => 'Betway Ontario',
            'official'    => 'https://betway.ca/',
            'cta'         => 'Play at Betway',
            'color'       => '#000000',
            'ink'         => '#ffffff',
            'review_slug' => 'betway-casino',
        ),
        'amazonslots' => array(
            'name'        => 'Amazon Slots',
            'title'       => 'Amazon Slots Ontario',
            'official'    => 'https://www.amazonslots.ca/',
            'cta'         => 'Play at Amazon Slots',
            'color'       => '#1d5c2e',
            'ink'         => '#ffe14d',
            'review_slug' => 'amazon-slots-casino',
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
 * Brands: betmgm, fanduel, jackpotcity, tooniebet, leovegas, casinodays,
 * bet365, tonybet, betway, amazonslots, caesars, northstar.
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
