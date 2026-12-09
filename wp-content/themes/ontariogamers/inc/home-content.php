<?php
/**
 * Homepage content shared between the template and structured data.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * FAQs for the homepage. Answers are plain text so they can be reused verbatim
 * in FAQPage schema (Google requires schema answers to match visible content).
 */
function ontariogamers_home_faqs() {
    return array(
        array(
            'q' => 'Is online gambling legal in Ontario?',
            'a' => 'Yes. Online gambling is legal in Ontario under the Gaming Control Act. Ontario players can legitimately bet on sports and casino games online.',
        ),
        array(
            'q' => 'What is the legal gambling age in Ontario?',
            'a' => 'Only those who are at least 19 years and physically located in the province can gamble online.',
        ),
        array(
            'q' => 'How can I tell if an online casino is legal in Ontario?',
            'a' => 'Legal online casinos in Ontario have the iGaming Ontario and AGCO logo right on the homepage. You should also be able to see the parent company and license number on the footer section. Prompt customer support and a well-equipped responsible gaming page are other signs of a legitimate casino site in Ontario.',
        ),
        array(
            'q' => 'What is the difference between regulated and unregulated online casinos in Ontario?',
            'a' => 'Regulated online casinos in Ontario have a local license from the AGCO and follow the strict provincial rules on responsible gaming, transparency, and fairness. Unregulated sites have international licenses like from the UKGC and MGA, meaning they don’t operate within the same rules or local oversight as regulated operators.',
        ),
        array(
            'q' => 'How do I choose a trustworthy Ontario online casino?',
            'a' => 'Take a look at our key casino features list to make sure your preferred site meets the criteria described. Alternatively, you can go with our list of best online casinos Ontario to choose one of the sites we’ve pre-rated for you.',
        ),
        array(
            'q' => 'Can I use Interac at Ontario online casinos?',
            'a' => 'Yes. Most top online gambling sites in Ontario list Interac as a supported payment option for deposits and withdrawals. But availability can vary from one site to the next. If you’re looking for instant Interac deposits and ultra fast Interac payouts, we recommend using bet365 Ontario as our payout landed in our account within 1 hour 42 minutes during testing.',
        ),
        array(
            'q' => 'How long do Ontario online casino withdrawals take?',
            'a' => 'Withdrawal times across Ontario online casinos vary depending on the operator’s internal processing rules and the payment option used. Interac payouts usually land within one to three days while Visa/Mastercard payouts can take up to 5 business days. Bank wire transfers typically take the longest, with processing times of up to 7 business days depending on the financial institution.',
        ),
        array(
            'q' => 'Where can I get help with problem gambling in Ontario?',
            'a' => 'You can contact ConnexOntario via its toll-free 24/7 helpline (1-866-531-2600) for referrals to relevant local counselling services, peer-to-peer support groups, and problem gambling treatment programs. Players can also reach out to CAMH, the Responsible Gambling Council, and Gamblers Anonymous via the helplines listed on this page.',
        ),
        array(
            'q' => 'What do I do if an Ontario casino won’t pay out?',
            'a' => 'First reach out to the casino’s support team with relevant documentation to formally request a resolution. If the issue isn’t resolved within a reasonable time frame, escalate the matter to iGaming Ontario or the Alcohol and Gaming Commission of Ontario (AGCO).',
        ),
        array(
            'q' => 'Do you pay tax on online casino winnings in Ontario?',
            'a' => 'According to the Canada Revenue Agency (CRA), online casino winnings are generally tax-free for Ontario players. However, gambling profits may be taxable if a player’s activities are considered a business rather than a recreational hobby. The CRA and the Tax Court of Canada assess this on a case-by-case basis, considering factors such as the frequency of gambling, the level of organisation, specialised knowledge or skills, and whether the activity is pursued as a means of earning a livelihood.',
        ),
    );
}

/**
 * "My Casino Comparison Ontario Test Log". `slug` links a row to its brand
 * (homepage review card or review post) and gives the row an #test-<slug> anchor.
 */
function ontariogamers_home_test_log() {
    return array(
        array('slug' => 'betmgm',      'name' => 'BetMGM Ontario',                'device' => 'iPhone + desktop', 'result' => 'My payout was completed in 6 hours and 15 minutes', 'advertised' => 'Up to 3 business days'),
        array('slug' => 'fanduel',     'name' => 'FanDuel Casino Ontario',        'device' => 'Desktop + iPhone', 'result' => 'My withdrawal came through in 27 hours and 22 minutes', 'advertised' => 'Up to 5 working days'),
        array('slug' => 'jackpotcity', 'name' => 'Jackpot City Casino Ontario',   'device' => 'iPhone + desktop', 'result' => 'My cashout landed in 11 hours 43 minutes', 'advertised' => 'Up to 6 business days'),
        array('slug' => 'tooniebet',   'name' => 'ToonieBet Ontario',             'device' => 'iPhone + desktop', 'result' => 'My payout arrived in 22 hours via Interac. I also tested a $93 PayPal payout that reached my bank account after 8 hours and 13 minutes', 'advertised' => 'Up to 5 business days'),
        array('slug' => 'leovegas',    'name' => 'LeoVegas Casino Ontario',       'device' => 'iPhone + desktop', 'result' => 'My cashout landed in 6 hours 15 minutes', 'advertised' => 'Up to 5 business days'),
        array('slug' => 'betway',      'name' => 'Betway Ontario',                'device' => 'Desktop + iPhone', 'result' => 'I received my payout after 25 hours', 'advertised' => 'Up to 3 business days'),
        array('slug' => 'amazonslots', 'name' => 'Amazon Slots Ontario',          'device' => 'iPhone + desktop', 'result' => 'The withdrawal took longer than most, landing on the third day', 'advertised' => 'Up to 5 business days'),
        array('slug' => 'bwin',        'name' => 'bwin Casino Ontario',           'device' => 'iPhone + desktop', 'result' => 'My payout landed after 23 hours and 30 minutes', 'advertised' => 'Up to 5 business days', 'review_slug' => 'bwin-casino-ontario-review-2026'),
        array('slug' => 'northstar',   'name' => 'NorthStar Bets Casino Ontario', 'device' => 'iPhone + desktop', 'result' => 'My withdrawal came through in 4 hours and 45 minutes', 'advertised' => 'Up to 3 business days'),
        array('slug' => 'bet365',      'name' => 'bet365 Casino Ontario',         'device' => 'iPhone + desktop', 'result' => 'I received my withdrawal in 1 hour 42 minutes', 'advertised' => 'Up to 3 working days', 'fastest' => true),
        array('slug' => 'casinodays',  'name' => 'Casino Days Ontario',           'device' => 'iPhone + desktop', 'result' => 'My payout landed in 2 hours and 10 minutes', 'advertised' => 'Up to 24 hours'),
        array('slug' => 'caesars',     'name' => 'Caesars Palace',                'device' => 'Mobile + app',     'result' => 'My cashout took 3 hours and 10 minutes', 'advertised' => 'Up to 5 business days'),
    );
}

/**
 * Sample rows for "Complete List of Licensed Online Casinos in Ontario".
 * `slug` = casino_review post to link to (optional).
 */
function ontariogamers_home_licensed() {
    return array(
        array('name' => '888casino Ontario',    'games' => '2,700+', 'sports' => true,  'app' => true, 'payout' => '2-8 days'),
        array('name' => 'Amazon Slots Ontario', 'games' => '1,000+', 'sports' => false, 'app' => true, 'payout' => '3-5 days', 'slug' => 'amazon-slots-casino'),
        array('name' => 'Bally Bet Ontario',    'games' => '1,200+', 'sports' => true,  'app' => true, 'payout' => '1-2 days'),
        array('name' => 'bet365 Ontario',       'games' => '3,000+', 'sports' => true,  'app' => true, 'payout' => '1-3 days', 'slug' => 'bet365-ontario-review-2026'),
        array('name' => 'Bet99 Ontario',        'games' => '3,100+', 'sports' => true,  'app' => true, 'payout' => '1-5 days'),
        array('name' => 'Betano Ontario',       'games' => '6,700+', 'sports' => true,  'app' => true, 'payout' => '1-5 days'),
    );
}

/**
 * "Latest Ontario iGaming News" bullets. `slug` = matching news post (optional).
 */
function ontariogamers_home_news_items() {
    return array(
        array('date' => 'November 25, 2026', 'text' => 'iGaming Ontario’s monthly market performance report revealed October 2026 had the highest monthly wagering activity with online players placing a record $10.7 billion in cash wagers and operators making a record $450.5 million in non-adjusted gross gaming revenue.'),
        array('date' => 'November 11, 2026', 'text' => 'Maverick Games ceases its operations in Ontario after acquiring its AGCO license in May 2025.'),
        array('date' => 'October 28, 2026',  'text' => 'iGaming Ontario’s monthly market report reveals Ontarians wagered $9.71 billion and had a record of 1.4 million active player accounts across provincially licensed online casinos, sportsbooks, and poker rooms.', 'slug' => 'ontario-igaming-hits-9-71b-casino-still-makes-82-of-all-revenue'),
        array('date' => 'October 26, 2026',  'text' => 'The International Association of Gaming Regulators (IAGR) launches a new free-to-use tool that lets players check if an iGaming site is licensed in various Canadian provinces, including Ontario.'),
        array('date' => 'October 6, 2026',   'text' => 'TheScore.Bet hit with maximum $200,000 AGCO penalty for offering cashout offers, including one worth over $380,000, that it didn’t honor.', 'slug' => 'thescore-hit-with-a-200000-agco-fine-over-misleading-cash-out-offer'),
    );
}

/**
 * Responsible gambling support services (cards) and helplines (table).
 */
function ontariogamers_home_rg_orgs() {
    return array(
        array('name' => 'The Centre for Addiction and Mental Health (CAMH)', 'url' => 'https://www.camh.ca/', 'text' => 'Canada’s largest mental health teaching hospital offers specialized gambling addiction treatment programs. Affiliated with the University of Toronto, it provides evidence-based therapy for compulsive gambling disorders.', 'ideal' => 'Addressing gambling habits that affect daily life.'),
        array('name' => 'iGaming Ontario', 'url' => 'https://igamingontario.ca/', 'text' => 'Ontario’s conduct-and-manage entity that oversees licensed online gambling sites. Apart from managing operating agreements, it also gathers information on charities, support services, and offers recourse for players seeking assistance.', 'ideal' => 'Finding operator-approved help or reporting incidents with licensed casinos.'),
        array('name' => 'ConnexOntario', 'url' => 'https://www.connexontario.ca/', 'text' => '24/7 information and referral specialists that connect Ontarians to health and social services across the province. It acts as a navigation hub for people experiencing problems with substance abuse, gambling, and mental illness.', 'ideal' => 'Finding local resources fast.'),
        array('name' => 'BetGuard', 'url' => '', 'text' => 'Launched in May 2026, BetGuard is Ontario’s province-wide self-exclusion program. It lets Ontarians block their access to all regulated online gambling sites for 6 months, 1 year, 2 years, 5 years, or a custom term using a single portal instead of self-excluding from each site individually. The program also stops operators from sending marketing materials while the exclusion is active.', 'ideal' => 'Players looking to restrict their access to all regulated Ontario casinos.'),
        array('name' => 'OLG PlaySmart', 'url' => 'https://www.playsmart.ca/', 'text' => 'The official Ontario government resource for Ontarians to access interactive guides on responsible gambling, self-assessment tests, and budgeting tools. OLG’s My PlayBreak program helps players self-exclude from land-based Ontario casinos or charitable gaming centres.', 'ideal' => 'Players who want to understand their gambling habits before they become a problem.'),
        array('name' => 'Gamblers Anonymous', 'url' => '', 'text' => 'A peer support group with a 12-step program for people struggling with compulsive gambling habits.', 'ideal' => 'Players seeking immediate help for problem gambling.'),
        array('name' => 'Responsible Gambling Council', 'url' => 'https://www.responsiblegambling.org/', 'text' => 'A national nonprofit that helps develop responsible gambling standards and also provides prevention resources, including ‘Know Your Limit’ self-assessment tests and educational material.', 'ideal' => 'Self-assessment and learning about responsible gambling.'),
    );
}

function ontariogamers_home_helplines() {
    return array(
        array('name' => 'The Centre for Addiction and Mental Health', 'phone' => '1-416-535-8501', 'for' => 'Evidence-based clinical treatment'),
        array('name' => 'iGaming Ontario', 'phone' => '1-416-326-8283', 'for' => 'Filing complaints with licensed iGaming operators'),
        array('name' => 'ConnexOntario', 'phone' => '1-866-531-2600', 'for' => 'Connecting with local resources'),
        array('name' => 'BetGuard', 'phone' => '1-416-479-0008', 'for' => 'Blocking access to all regulated iGaming sites in Ontario'),
        array('name' => 'OLG PlaySmart', 'phone' => '1-833-888-2306', 'for' => 'Blocking access to land-based casinos and charitable gaming centres in Ontario'),
        array('name' => 'Ontario problem gambling helpline (CAMH)', 'phone' => '1-888-230-3505', 'for' => 'Gambling-specific support'),
        array('name' => 'Gamblers Anonymous', 'phone' => '1-855-222-5542', 'for' => 'Support groups for gambling, drug abuse, and mental illness'),
        array('name' => 'Responsible Gambling Council', 'phone' => '1-416-499-9800', 'for' => 'Self-assessment and prevention'),
    );
}

/**
 * Permalink of a published post by slug (any type), or '' — for optional links.
 */
function ontariogamers_home_post_url($slug, $type = 'casino_review') {
    if (!$slug) {
        return '';
    }
    $p = get_page_by_path($slug, OBJECT, $type);
    return ($p && 'publish' === $p->post_status) ? get_permalink($p) : '';
}

/**
 * Small inline SVG icons (stroke style) for the homepage.
 */
function ontariogamers_icon($name) {
    $paths = array(
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'x'       => '<path d="M18 6 6 18M6 6l12 12"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield'  => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/>',
        'star'    => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9L12 3Z"/>',
        'alert'   => '<path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4M12 17h.01"/>',
        'game'    => '<rect x="2" y="7" width="20" height="11" rx="4"/><path d="M7 11v3M5.5 12.5h3M15 12h.01M18 13h.01"/>',
        'card'    => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
        'gift'    => '<rect x="3" y="8" width="18" height="13" rx="1"/><path d="M12 8v13M3 12h18M12 8S10 3 7.5 4.5 9 8 12 8Zm0 0s2-5 4.5-3.5S15 8 12 8Z"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'pin'     => '<path d="M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/>',
        'scale'   => '<path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0L6 7Zm12 0-3 7a3 3 0 0 0 6 0l-3-7Z"/>',
        'pause'   => '<circle cx="12" cy="12" r="9"/><path d="M10 9v6M14 9v6"/>',
        'stop'    => '<circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/>',
        'wallet'  => '<path d="M3 7a2 2 0 0 1 2-2h13v4"/><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M16 13.5h.01"/>',
        'idcard'  => '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5 16a3 3 0 0 1 6 0M14 10h5M14 14h3"/>',
        'home'    => '<path d="m3 11 9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>',
        'bulb'    => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3Z"/>',
        'news'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/>',
    );
    if (!isset($paths[$name])) {
        return '';
    }
    return '<svg class="hp-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

/**
 * Compact review row (logo · name · rating/withdrawal · Review + Play).
 * Must be called inside a post loop (casino_review or rated sports_pick).
 */
function ontariogamers_home_mini_row() {
    $id         = get_the_ID();
    $rating     = get_post_meta($id, 'casino_rating', true);
    $affiliate  = get_post_meta($id, 'casino_affiliate_url', true);
    $withdrawal = get_post_meta($id, 'casino_withdrawal_time', true);
    ?>
    <div class="hp-mini">
        <div class="hp-mini__logo"><?php echo ontariogamers_casino_logo_linked('casino-logo', 'casino-logo'); ?></div>
        <div class="hp-mini__info">
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p class="hp-mini__meta">
                <?php if ($rating) : ?><span><?php echo ontariogamers_icon('star'); ?><?php echo esc_html($rating); ?>/10</span><?php endif; ?>
                <?php if ($withdrawal) : ?><span><?php echo ontariogamers_icon('clock'); ?>Withdrawal: <?php echo esc_html($withdrawal); ?></span><?php endif; ?>
            </p>
        </div>
        <div class="hp-mini__cta">
            <a href="<?php the_permalink(); ?>" class="hp-btn hp-btn--outline hp-btn--sm">Review</a>
            <?php if ($affiliate) : ?>
                <a href="<?php echo esc_url($affiliate); ?>" class="hp-btn hp-btn--play hp-btn--sm" target="_blank" rel="<?php echo esc_attr(ontariogamers_aff_rel()); ?>">Play<span class="screen-reader-text"> at <?php echo esc_html(get_the_title()); ?> (opens in a new tab)</span></a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * Homepage structured data: FAQPage + an ItemList of the ranked casinos.
 */
function ontariogamers_home_schema() {
    if (!is_front_page()) {
        return;
    }

    $faq = array();
    foreach (ontariogamers_home_faqs() as $item) {
        $faq[] = array(
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => array('@type' => 'Answer', 'text' => $item['a']),
        );
    }

    $list = array();
    if (function_exists('ontariogamers_top6_table_brands')) {
        $pos = 1;
        foreach (ontariogamers_top6_table_brands() as $b) {
            $list[] = array(
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => $b['title'],
                'url'      => home_url('/#review-' . $b['slug']),
            );
        }
    }

    $graph = array(
        array(
            '@type'      => 'FAQPage',
            '@id'        => home_url('/#faq'),
            'mainEntity' => $faq,
        ),
    );
    if ($list) {
        $graph[] = array(
            '@type'           => 'ItemList',
            '@id'             => home_url('/#top-6'),
            'name'            => 'My Top 6 Online Casinos in Ontario for Real Money',
            'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
            'numberOfItems'   => count($list),
            'itemListElement' => $list,
        );
    }

    echo "\n" . '<script type="application/ld+json">'
        . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . '</script>' . "\n";
}
add_action('wp_head', 'ontariogamers_home_schema', 30);
