<?php
/**
 * DoorFall Marketing Studio
 * Built-in Help & Documentation.
 *
 * Publisher: DoorFall
 * Commercial distribution: BoxMarked.com
 */

defined('ABSPATH') || exit;

final class DFMS_Help_Center {

    const PAGE = 'dfms-help-center';

    public static function init() {

        add_action(
            'admin_menu',
            array(__CLASS__, 'menu'),
            90
        );

        add_action(
            'admin_enqueue_scripts',
            array(__CLASS__, 'assets')
        );
    }

    public static function menu() {

        add_submenu_page(
            'doorfall-marketing-studio',
            'Help & Documentation',
            'Help & Documentation',
            'manage_options',
            self::PAGE,
            array(__CLASS__, 'render')
        );
    }

    public static function assets($hook) {

        if (
            !current_user_can('manage_options') ||
            !isset($_GET['page']) || // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            !is_string($_GET['page']) || // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            sanitize_key(wp_unslash($_GET['page'])) !== self::PAGE // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ) {
            return;
        }

        $css = 'assets/css/help-center.css';
        $js  = 'assets/js/help-center.js';

        if (is_readable(DFMS_PATH . $css)) {

            wp_enqueue_style(
                'dfms-help-center',
                DFMS_URL . $css,
                array(),
                filemtime(DFMS_PATH . $css)
            );
        }

        if (is_readable(DFMS_PATH . $js)) {

            wp_enqueue_script(
                'dfms-help-center',
                DFMS_URL . $js,
                array(),
                filemtime(DFMS_PATH . $js),
                true
            );
        }
    }

    private static function categories() {

        return array(

            'getting-started' => array(
                'title' => 'Getting Started',
                'icon' => 'admin-home',
                'articles' => array(
                    'getting-started',
                    'campaign-builder'
                )
            ),

            'free-modules' => array(
                'title' => 'Free Modules',
                'icon' => 'megaphone',
                'articles' => array(
                    'popups',
                    'announcement-bars',
                    'countdown-timers'
                )
            ),

            'support' => array(
                'title' => 'Help & Support',
                'icon' => 'shield',
                'articles' => array(
                    'troubleshooting',
                    'faq'
                )
            )
        );
    }

    private static function articles() {

        static $articles = null;

        if ($articles !== null) {
            return $articles;
        }

        $articles = array();

        foreach (self::categories() as $category => $group) {

            foreach ($group['articles'] as $slug) {

                $file = DFMS_PATH .
                    'admin/documentation/' .
                    $slug . '.php';

                if (!is_readable($file)) {
                    continue;
                }

                $article = require $file;

                if (
                    !is_array($article) ||
                    empty($article['title']) ||
                    empty($article['content'])
                ) {
                    continue;
                }

                $article['slug'] = $slug;
                $article['category'] = $category;
                $article['description'] =
                    $article['description'] ?? '';

                $article['keywords'] =
                    $article['keywords'] ?? '';

                $articles[$slug] = $article;
            }
        }

        return $articles;
    }

    private static function url($article = '', $search = '') {

        $args = array(
            'page' => self::PAGE
        );

        if ($article !== '') {
            $args['article'] = $article;
        }

        if ($search !== '') {
            $args['q'] = $search;
        }

        return add_query_arg(
            $args,
            admin_url('admin.php')
        );
    }

    private static function text($html) {

        $text = preg_replace(
            '/<[^>]+>/',
            ' ',
            $html
        );

        $text = html_entity_decode(
            wp_strip_all_tags($text),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        return trim(
            preg_replace('/\s+/u', ' ', $text)
        );
    }

    private static function search($query, $articles) {

        $query = self::text($query);

        if ($query === '') {
            return array();
        }

        $terms = preg_split(
            '/\s+/u',
            strtolower($query),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $terms = array_slice(
            array_unique($terms),
            0,
            15
        );

        $results = array();

        foreach ($articles as $slug => $article) {

            $title = self::text($article['title']);

            $description = self::text(
                $article['description']
            );

            $keywords = self::text(
                $article['keywords']
            );

            $content = self::text(
                $article['content']
            );

            $combined = implode(' ', array(
                $title,
                $description,
                $keywords,
                $content
            ));

            $score = 0;
            $matched = true;

            foreach ($terms as $term) {

                if (stripos($combined, $term) === false) {
                    $matched = false;
                    break;
                }

                if (stripos($title, $term) !== false) {
                    $score += 20;
                }

                if (stripos($description, $term) !== false) {
                    $score += 8;
                }

                if (stripos($keywords, $term) !== false) {
                    $score += 6;
                }

                if (stripos($content, $term) !== false) {
                    $score += 2;
                }
            }

            if (!$matched) {
                continue;
            }

            if (stripos($title, $query) !== false) {
                $score += 30;
            }

            if (stripos($content, $query) !== false) {
                $score += 5;
            }

            $article['score'] = $score;

            $results[$slug] = $article;
        }

        uasort(
            $results,
            function ($a, $b) {

                $score = $b['score'] <=> $a['score'];

                return $score !== 0
                    ? $score
                    : strcasecmp(
                        $a['title'],
                        $b['title']
                    );
            }
        );

        return $results;
    }

    private static function related($slug) {

        $map = array(
            'getting-started' => array('campaign-builder', 'faq'),
            'campaign-builder' => array('popups', 'announcement-bars', 'countdown-timers'),
            'popups' => array('campaign-builder', 'troubleshooting'),
            'announcement-bars' => array('campaign-builder', 'troubleshooting'),
            'countdown-timers' => array('campaign-builder', 'troubleshooting'),
            'faq' => array('getting-started', 'troubleshooting'),
            'troubleshooting' => array('faq', 'campaign-builder'),
        );
        return $map[$slug] ?? array();
    }

    private static function prepare_content($content) {

        $headings = array();
        $used = array();

        // Related articles are rendered separately
        // as clickable documentation links.
        $content = preg_replace(
            '~<h2>\s*Related Documentation\s*</h2>.*$~is',
            '',
            $content
        );

        $content = preg_replace_callback(

            '~<h([23])>(.*?)</h\1>~is',

            function ($match) use (&$headings, &$used) {

                $title = self::text($match[2]);

                $base = sanitize_title($title);

                if ($base === '') {
                    $base = 'section';
                }

                $id = 'dfms-doc-' . $base;
                $suffix = 2;

                while (isset($used[$id])) {

                    $id = 'dfms-doc-' .
                        $base . '-' . $suffix;

                    $suffix++;
                }

                $used[$id] = true;

                $headings[] = array(
                    'id' => $id,
                    'title' => $title,
                    'level' => (int) $match[1]
                );

                return '<h' . $match[1] .
                    ' id="' . esc_attr($id) . '">' .
                    wp_kses_post($match[2]) .
                    '</h' . $match[1] . '>';
            },

            $content
        );

        return array(
            'content' => $content,
            'headings' => $headings
        );
    }

    private static function render_sidebar(
        $categories,
        $articles,
        $current
    ) {
        ?>
        <aside class="dfms-help-sidebar">

            <div class="dfms-help-sidebar-title">
                <span class="dashicons dashicons-book-alt"
                      aria-hidden="true"></span>
                Documentation
            </div>

            <nav aria-label="Documentation articles">

                <?php foreach ($categories as $key => $group) : ?>

                    <section class="dfms-help-category
                        dfms-help-category-<?php
                            echo esc_attr($key);
                        ?>">

                        <h2>
                            <span class="dashicons dashicons-<?php
                                echo esc_attr($group['icon']);
                            ?>" aria-hidden="true"></span>

                            <?php echo esc_html($group['title']); ?>
                        </h2>

                        <?php foreach ($group['articles'] as $slug) : ?>

                            <?php if (!isset($articles[$slug])) {
                                continue;
                            } ?>

                            <a class="dfms-help-nav-link <?php
                                echo $current === $slug
                                    ? 'is-active'
                                    : '';
                            ?>"
                               href="<?php
                                   echo esc_url(self::url($slug));
                               ?>"
                               <?php if ($current === $slug) : ?>
                                   aria-current="page"
                               <?php endif; ?>>

                                <?php echo esc_html(
                                    $articles[$slug]['title']
                                ); ?>

                            </a>

                        <?php endforeach; ?>

                    </section>

                <?php endforeach; ?>

            </nav>

            <div class="dfms-help-sidebar-footer">
                <?php echo esc_html(count($articles)); ?>
                documentation articles
            </div>

        </aside>
        <?php
    }

    private static function render_search(
        $query,
        $categories,
        $articles
    ) {

        $results = self::search(
            $query,
            $articles
        );

        ?>
        <section class="dfms-help-search-results">

            <div class="dfms-help-breadcrumb">
                <a href="<?php echo esc_url(self::url()); ?>">
                    Documentation
                </a>
                <span aria-hidden="true">/</span>
                Search results
            </div>

            <h2 class="dfms-help-article-title">
                Search results
            </h2>

            <p class="dfms-help-search-summary">

                <?php echo esc_html(
                    sprintf(
                        /* translators: 1: Number of articles found, 2: Search query. */
                        _n(
                            '%1$d article found for "%2$s".',
                            '%1$d articles found for "%2$s".',
                            count($results),
                            'doorfall-marketing-studio'
                        ),
                        count($results),
                        $query
                    )
                ); ?>

            </p>

            <?php if (!$results) : ?>

                <div class="dfms-help-empty">

                    <span class="dashicons dashicons-search"
                          aria-hidden="true"></span>

                    <h3>No matching articles</h3>

                    <p>
                        Try a shorter search or different
                        keywords, such as popup, countdown or campaign.
                    </p>

                    <a class="button"
                       href="<?php echo esc_url(self::url()); ?>">
                        Browse documentation
                    </a>

                </div>

            <?php else : ?>

                <div class="dfms-help-result-list">

                    <?php foreach ($results as $slug => $article) : ?>

                        <a class="dfms-help-result"
                           href="<?php
                               echo esc_url(self::url($slug));
                           ?>">

                            <span class="dfms-help-result-category">

                                <?php echo esc_html(
                                    $categories[
                                        $article['category']
                                    ]['title']
                                ); ?>

                            </span>

                            <strong>
                                <?php echo esc_html($article['title']); ?>
                            </strong>

                            <span class="dfms-help-result-description">

                                <?php echo esc_html(
                                    $article['description']
                                ); ?>

                            </span>

                            <span class="dfms-help-result-open">

                                Read article

                                <span class="dashicons
                                    dashicons-arrow-right-alt"
                                    aria-hidden="true"></span>

                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>
        <?php
    }

    private static function render_article(
        $slug,
        $categories,
        $articles
    ) {

        $article = $articles[$slug];

        $category = $categories[
            $article['category']
        ];

        $prepared = self::prepare_content(
            $article['content']
        );

        $keys = array_keys($articles);

        $index = array_search(
            $slug,
            $keys,
            true
        );

        $previous = $index > 0
            ? $keys[$index - 1]
            : null;

        $next = isset($keys[$index + 1])
            ? $keys[$index + 1]
            : null;

        ?>
        <article class="dfms-help-article">

            <div class="dfms-help-breadcrumb">

                <a href="<?php echo esc_url(self::url()); ?>">
                    Documentation
                </a>

                <span aria-hidden="true">/</span>

                <?php echo esc_html($category['title']); ?>

            </div>

            <header class="dfms-help-article-header">

                <div class="dfms-help-article-heading">

                    <h2 class="dfms-help-article-title">

                        <?php echo esc_html($article['title']); ?>

                    </h2>

                    <?php if (
                        $article['category'] === 'pro-modules'
                    ) : ?>

                        <span class="dfms-help-edition
                            dfms-help-edition-pro">
                            PRO
                        </span>

                    <?php elseif (
                        $article['category'] === 'free-modules'
                    ) : ?>

                        <span class="dfms-help-edition
                            dfms-help-edition-free">
                            FREE
                        </span>

                    <?php endif; ?>

                </div>

                <p class="dfms-help-article-description">

                    <?php echo esc_html(
                        $article['description']
                    ); ?>

                </p>

            </header>

            <?php if (count($prepared['headings']) > 2) : ?>

                <details class="dfms-help-toc">

                    <summary>

                        <span class="dashicons dashicons-list-view"
                              aria-hidden="true"></span>

                        In this article

                    </summary>

                    <nav aria-label="Article contents">

                        <?php foreach (
                            $prepared['headings'] as $heading
                        ) : ?>

                            <a class="dfms-help-toc-level-<?php
                                echo esc_attr($heading['level']);
                            ?>"
                               href="#<?php
                                   echo esc_attr($heading['id']);
                               ?>">

                                <?php echo esc_html(
                                    $heading['title']
                                ); ?>

                            </a>

                        <?php endforeach; ?>

                    </nav>

                </details>

            <?php endif; ?>

            <div class="dfms-help-article-content">

                <?php echo wp_kses_post($prepared['content']); ?>

            </div>

            <?php $related = self::related($slug); ?>

            <?php if ($related) : ?>

                <section class="dfms-help-related">

                    <h2>Related articles</h2>

                    <div class="dfms-help-related-grid">

                        <?php foreach ($related as $related_slug) : ?>

                            <?php if (!isset(
                                $articles[$related_slug]
                            )) {
                                continue;
                            } ?>

                            <a href="<?php echo esc_url(
                                self::url($related_slug)
                            ); ?>">

                                <span>

                                    <?php echo esc_html(
                                        $articles[$related_slug]['title']
                                    ); ?>

                                </span>

                                <span class="dashicons
                                    dashicons-arrow-right-alt2"
                                    aria-hidden="true"></span>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

            <nav class="dfms-help-article-pagination"
                 aria-label="Previous and next documentation articles">

                <div>

                    <?php if ($previous !== null) : ?>

                        <a href="<?php echo esc_url(
                            self::url($previous)
                        ); ?>">

                            <small>Previous article</small>

                            <strong>

                                <span class="dashicons
                                    dashicons-arrow-left-alt2"
                                    aria-hidden="true"></span>

                                <?php echo esc_html(
                                    $articles[$previous]['title']
                                ); ?>

                            </strong>

                        </a>

                    <?php endif; ?>

                </div>

                <div>

                    <?php if ($next !== null) : ?>

                        <a href="<?php echo esc_url(
                            self::url($next)
                        ); ?>">

                            <small>Next article</small>

                            <strong>

                                <?php echo esc_html(
                                    $articles[$next]['title']
                                ); ?>

                                <span class="dashicons
                                    dashicons-arrow-right-alt2"
                                    aria-hidden="true"></span>

                            </strong>

                        </a>

                    <?php endif; ?>

                </div>

            </nav>

        </article>
        <?php
    }

    public static function render() {

        if (!current_user_can('manage_options')) {
            wp_die('Access denied.');
        }

        $categories = self::categories();
        $articles = self::articles();

        if (!$articles) {
            wp_die('Documentation is unavailable.');
        }

        $current = isset($_GET['article']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            is_string($_GET['article']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            ? sanitize_key(wp_unslash($_GET['article'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            : 'getting-started';

        if (!isset($articles[$current])) {

            $current = array_key_first($articles);
        }

        $query = isset($_GET['q']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            is_string($_GET['q']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            ? sanitize_text_field(wp_unslash($_GET['q'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            : '';

        $query = trim(
            wp_html_excerpt($query, 200, '')
        );

        ?>
        <div class="wrap dfms-help">

            <header class="dfms-help-hero">

                <div class="dfms-help-hero-kicker">
                    DOORFALL MARKETING STUDIO
                </div>

                <div class="dfms-edition-heading">
    <h1>Help &amp; Documentation</h1>
    <?php dfms_render_header_edition(); ?>
</div>

                <p>
                    Everything you need to create, manage
                    and optimize your marketing campaigns.
                </p>

                <form method="get"
                      action="<?php echo esc_url(
                          admin_url('admin.php')
                      ); ?>"
                      class="dfms-help-search"
                      role="search">

                    <input type="hidden"
                           name="page"
                           value="<?php echo esc_attr(self::PAGE); ?>">

                    <label class="screen-reader-text"
                           for="dfms-help-search-input">
                        Search documentation
                    </label>

                    <span class="dashicons dashicons-search"
                          aria-hidden="true"></span>

                    <input type="search"
                           name="q"
                           id="dfms-help-search-input"
                           value="<?php echo esc_attr($query); ?>"
                           placeholder="Search documentation..."
                           maxlength="200"
                           autocomplete="off">

                    <button type="submit">
                        Search
                    </button>

                </form>

                <div class="dfms-help-popular">

                    <span>Popular topics:</span>
                    <a href="<?php echo esc_url(self::url('popups')); ?>">Popups</a>
                    <a href="<?php echo esc_url(self::url('announcement-bars')); ?>">Announcement Bars</a>
                    <a href="<?php echo esc_url(self::url('countdown-timers')); ?>">Countdown Timers</a>

                </div>

            </header>

            <div class="dfms-help-layout">

                <?php self::render_sidebar(
                    $categories,
                    $articles,
                    $query === '' ? $current : ''
                ); ?>

                <main class="dfms-help-main">

                    <?php if ($query !== '') : ?>

                        <?php self::render_search(
                            $query,
                            $categories,
                            $articles
                        ); ?>

                    <?php else : ?>

                        <?php self::render_article(
                            $current,
                            $categories,
                            $articles
                        ); ?>

                    <?php endif; ?>

                </main>

            </div>

            <footer class="dfms-help-footer">

                <span>
                    DoorFall Marketing Studio
                    &middot; Version <?php echo esc_html(
                        DFMS_VERSION
                    ); ?>
                </span>

                <span>
                    Published by DoorFall
                    &middot;
                    Commercial edition available from

                    <a href="https://boxmarked.com"
                       target="_blank"
                       rel="noopener noreferrer">
                        BoxMarked.com
                    </a>

                </span>

            </footer>

        </div>
        <?php
    }
}

DFMS_Help_Center::init();
