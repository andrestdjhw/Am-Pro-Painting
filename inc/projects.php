<?php
/**
 * "project" post type (BRIEF §4.17): /projects/ and /projects/{slug}/.
 *
 * Fields (meta box below): type, city, property type, scope (list), site restrictions, products,
 * duration (only if the client gives it), The challenge / What we did / Handoff, before / during /
 * after photos, client review, and publish permission. Without permission a project is never shown
 * to visitors (list, single page, reels or sitemap); editors still see it, marked as unpublished.
 *
 * H1 of a case = "{post title} in {city}" → write the title as the scope, e.g. "Full exterior repaint".
 * The excerpt is the one-line scope used on cards ("Pressure wash, stucco crack repair, two coats…").
 */

define('AMPRO_PROJECTS_VERSION', '1'); // bump to flush rewrite rules after changing the post type

/** Project types (BRIEF §4.17) and the filter group each belongs to (BRIEF §4.17 filters). */
function ampro_project_types() {
  return array(
    'Interior'       => 'homes',
    'Exterior'       => 'homes',
    'Cabinets'       => 'homes',
    'Apartment turn' => 'properties',
    'HOA'            => 'properties',
    'Commercial'     => 'commercial',
    'Epoxy'          => 'epoxy',
  );
}

function ampro_project_filters() {
  return array(
    'all'        => 'All',
    'homes'      => 'Homes',
    'properties' => 'Properties & HOAs',
    'commercial' => 'Commercial',
    'epoxy'      => 'Epoxy Floors',
  );
}

function ampro_register_projects() {
  register_post_type('project', array(
    'labels' => array(
      'name'          => 'Projects',
      'singular_name' => 'Project',
      'add_new_item'  => 'Add project',
      'edit_item'     => 'Edit project',
      'all_items'     => 'All projects',
    ),
    'public'       => true,
    'has_archive'  => 'projects',
    'rewrite'      => array('slug' => 'projects', 'with_front' => false),
    'menu_icon'    => 'dashicons-portfolio',
    'menu_position'=> 20,
    'supports'     => array('title', 'excerpt', 'thumbnail', 'revisions'),
    'show_in_rest' => true,
  ));

  if (get_option('ampro_projects_version') !== AMPRO_PROJECTS_VERSION) {
    flush_rewrite_rules(false);
    update_option('ampro_projects_version', AMPRO_PROJECTS_VERSION);
  }
}
add_action('init', 'ampro_register_projects');

/* ---------- Data ---------- */

function ampro_project_ok($id) {
  return get_post_meta($id, '_ampro_publish_ok', true) === '1';
}

function ampro_project_lines($id, $key) {
  $raw = (string) get_post_meta($id, $key, true);
  return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
}

function ampro_project_ids($id, $key) {
  return array_values(array_filter(array_map('absint', explode(',', (string) get_post_meta($id, $key, true)))));
}

/** Everything a template needs about one project. */
function ampro_project($id) {
  $types = ampro_project_types();
  $type  = (string) get_post_meta($id, '_ampro_type', true);
  $city  = trim((string) get_post_meta($id, '_ampro_city', true));
  $title = get_the_title($id);
  $before = ampro_project_ids($id, '_ampro_before');
  $during = ampro_project_ids($id, '_ampro_during');
  $after  = ampro_project_ids($id, '_ampro_after');
  $cover  = get_post_thumbnail_id($id);
  if (!$cover) $cover = $after ? $after[0] : ($during ? $during[0] : ($before ? $before[0] : 0));

  return array(
    'id'           => $id,
    'url'          => get_permalink($id),
    'ok'           => ampro_project_ok($id),
    'type'         => $type,
    'group'        => isset($types[$type]) ? $types[$type] : '',
    'city'         => $city,
    'title'        => $title,
    'h1'           => $city ? sprintf('%s in %s', $title, $city) : $title,
    'label'        => implode(' · ', array_filter(array($type, $city))),
    'line'         => has_excerpt($id) ? get_the_excerpt($id) : '',
    'property'     => trim((string) get_post_meta($id, '_ampro_property', true)),
    'scope'        => ampro_project_lines($id, '_ampro_scope'),
    'restrictions' => ampro_project_lines($id, '_ampro_restrictions'),
    'products'     => ampro_project_lines($id, '_ampro_products'),
    'duration'     => trim((string) get_post_meta($id, '_ampro_duration', true)),
    'challenge'    => (string) get_post_meta($id, '_ampro_challenge', true),
    'did'          => (string) get_post_meta($id, '_ampro_did', true),
    'handoff'      => (string) get_post_meta($id, '_ampro_handoff', true),
    'before'       => $before,
    'during'       => $during,
    'after'        => $after,
    'cover'        => $cover,
    'review'       => trim((string) get_post_meta($id, '_ampro_review', true)),
    'review_by'    => trim((string) get_post_meta($id, '_ampro_review_by', true)),
  );
}

/**
 * Projects visitors may see (editors also get the ones without permission).
 * $types: optional list of project types (e.g. array('Interior')); $city: optional exact city name.
 */
function ampro_get_projects($types = array(), $limit = -1, $city = '') {
  $meta = array();
  if (!ampro_dev()) $meta[] = array('key' => '_ampro_publish_ok', 'value' => '1');
  if ($types) $meta[] = array('key' => '_ampro_type', 'value' => (array) $types, 'compare' => 'IN');
  if ($city) $meta[] = array('key' => '_ampro_city', 'value' => $city);

  $q = get_posts(array(
    'post_type'      => 'project',
    'post_status'    => 'publish',
    'posts_per_page' => $limit,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
    'meta_query'     => $meta,
    'fields'         => 'ids',
  ));
  return array_map('ampro_project', $q);
}

/** <img> for a project photo; alt = attachment alt, else the case H1. */
function ampro_project_img($att, $p, $size = 'large', $class = '', $attrs = '') {
  if (!$att) return '';
  $alt = trim((string) get_post_meta($att, '_wp_attachment_image_alt', true));
  return wp_get_attachment_image($att, $size, false, array(
    'class'   => $class,
    'alt'     => $alt ? $alt : $p['h1'],
    'loading' => strpos($attrs, 'eager') !== false ? 'eager' : 'lazy',
  ));
}

/* ---------- Visibility: never show a project without publish permission ---------- */

function ampro_projects_query($q) {
  if (is_admin() || !$q->is_main_query()) return;
  if ($q->is_post_type_archive('project')) {
    $q->set('posts_per_page', -1);
    $q->set('orderby', array('menu_order' => 'ASC', 'date' => 'DESC'));
  }
  // List and single case: without permission the post is not found at all (real 404, nothing leaks).
  if (!ampro_dev() && ($q->is_post_type_archive('project') || $q->get('post_type') === 'project')) {
    $q->set('meta_query', array(array('key' => '_ampro_publish_ok', 'value' => '1')));
  }
}
add_action('pre_get_posts', 'ampro_projects_query');


add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type === 'project') {
    $args['meta_query'] = array(array('key' => '_ampro_publish_ok', 'value' => '1'));
  }
  return $args;
}, 10, 2);

/** No index while the list is empty (editors-only placeholders) or for unpublished cases. */
add_filter('wp_robots', function ($robots) {
  $empty = is_post_type_archive('project') && !ampro_get_projects(array(), 1);
  $hidden = is_singular('project') && !ampro_project_ok(get_queried_object_id());
  if ($empty || $hidden) {
    $robots['noindex'] = true;
    $robots['follow'] = true;
  }
  return $robots;
});

/* ---------- SEO: title and description (only without Rank Math / Yoast) ---------- */

add_filter('pre_get_document_title', function ($title) {
  if (ampro_seo_plugin_active()) return $title;
  // TODO: [PENDIENTE] meta title/description for /projects/ (not in the brief).
  if (is_singular('project')) {
    $p = ampro_project(get_queried_object_id());
    return $p['h1'] . ' | AM PRO Painting';
  }
  return $title;
}, 20);

add_action('wp_head', function () {
  if (ampro_seo_plugin_active() || !is_singular('project')) return;
  $p = ampro_project(get_queried_object_id());
  if ($p['line']) printf('<meta name="description" content="%s">' . "\n", esc_attr($p['line']));
}, 1);

/* ---------- Admin: meta box ---------- */

function ampro_project_fields() {
  return array(
    '_ampro_type'         => array('Type', 'select'),
    '_ampro_city'         => array('City', 'text'),
    '_ampro_property'     => array('Property type', 'text', 'e.g. Two-story stucco home, 120-unit apartment community'),
    '_ampro_scope'        => array('Scope (one item per line)', 'lines'),
    '_ampro_restrictions' => array('Site restrictions (one per line)', 'lines', 'e.g. Occupied building, residents notified 72 hours ahead'),
    '_ampro_products'     => array('Products (one per line)', 'lines'),
    '_ampro_duration'     => array('Duration', 'text', 'Only if the client gives it. Leave empty otherwise.'),
    '_ampro_challenge'    => array('The challenge', 'textarea'),
    '_ampro_did'          => array('What we did', 'textarea'),
    '_ampro_handoff'      => array('Handoff', 'textarea'),
    '_ampro_before'       => array('Photos — before', 'images'),
    '_ampro_during'       => array('Photos — during', 'images'),
    '_ampro_after'        => array('Photos — after', 'images'),
    '_ampro_review'       => array('Client review (exact words, only if it exists)', 'textarea'),
    '_ampro_review_by'    => array('Review author (as the client approved it)', 'text'),
  );
}

add_action('add_meta_boxes_project', function () {
  add_meta_box('ampro-project', 'Project file', 'ampro_project_metabox', 'project', 'normal', 'high');
  add_meta_box('ampro-project-ok', 'Publish permission', 'ampro_project_ok_metabox', 'project', 'side', 'high');
});

function ampro_project_ok_metabox($post) {
  printf(
    '<label><input type="checkbox" name="_ampro_publish_ok" value="1"%s> The client gave permission to publish this project.</label><p class="description">Without it, visitors never see this project (list, page, reels or sitemap).</p>',
    checked(ampro_project_ok($post->ID), true, false)
  );
}

function ampro_project_metabox($post) {
  wp_nonce_field('ampro_project', 'ampro_project_nonce');
  echo '<p class="description">Title = the scope, e.g. "Full exterior repaint". The page H1 becomes "{title} in {city}". Excerpt = one-line scope for cards. Real photos only: no stock, no AI.</p>';
  echo '<table class="form-table" role="presentation">';
  foreach (ampro_project_fields() as $key => $f) {
    $val = (string) get_post_meta($post->ID, $key, true);
    printf('<tr><th scope="row"><label for="%1$s">%2$s</label></th><td>', esc_attr($key), esc_html($f[0]));
    switch ($f[1]) {
      case 'select':
        echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '"><option value="">—</option>';
        foreach (array_keys(ampro_project_types()) as $t) {
          printf('<option value="%1$s"%2$s>%1$s</option>', esc_attr($t), selected($val, $t, false));
        }
        echo '</select>';
        break;
      case 'lines':
        printf('<textarea id="%1$s" name="%1$s" rows="4" class="large-text">%2$s</textarea>', esc_attr($key), esc_textarea($val));
        break;
      case 'textarea':
        printf('<textarea id="%1$s" name="%1$s" rows="5" class="large-text">%2$s</textarea>', esc_attr($key), esc_textarea($val));
        break;
      case 'images':
        $ids = ampro_project_ids($post->ID, $key);
        printf('<div class="ampro-images" data-key="%1$s"><input type="hidden" name="%1$s" value="%2$s"><div class="ampro-thumbs" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px">', esc_attr($key), esc_attr(implode(',', $ids)));
        foreach ($ids as $att) echo wp_get_attachment_image($att, array(80, 80), false, array('style' => 'width:80px;height:80px;object-fit:cover;border-radius:4px'));
        echo '</div><button type="button" class="button ampro-pick">Choose photos</button> <button type="button" class="button-link ampro-clear">Clear</button></div>';
        break;
      default:
        $list = $key === '_ampro_city' ? ' list="ampro-cities"' : '';
        printf('<input type="text" id="%1$s" name="%1$s" value="%2$s" class="regular-text"%3$s>', esc_attr($key), esc_attr($val), $list);
    }
    if (!empty($f[2])) printf('<p class="description">%s</p>', esc_html($f[2]));
    echo '</td></tr>';
  }
  echo '</table><datalist id="ampro-cities">';
  foreach (array('Perris', 'Menifee', 'Moreno Valley', 'Riverside', 'Temecula', 'Hemet', 'Corona', 'Murrieta', 'Lake Elsinore', 'San Jacinto', 'Wildomar', 'Canyon Lake') as $c) {
    printf('<option value="%s">', esc_attr($c));
  }
  echo '</datalist>';
}

add_action('save_post_project', function ($post_id) {
  if (!isset($_POST['ampro_project_nonce']) || !wp_verify_nonce($_POST['ampro_project_nonce'], 'ampro_project')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;

  foreach (ampro_project_fields() as $key => $f) {
    $raw = isset($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
    switch ($f[1]) {
      case 'select':
        $val = array_key_exists($raw, ampro_project_types()) ? $raw : '';
        break;
      case 'images':
        $val = implode(',', array_filter(array_map('absint', explode(',', $raw))));
        break;
      case 'lines':
      case 'textarea':
        $val = sanitize_textarea_field($raw);
        break;
      default:
        $val = sanitize_text_field($raw);
    }
    update_post_meta($post_id, $key, $val);
  }
  update_post_meta($post_id, '_ampro_publish_ok', empty($_POST['_ampro_publish_ok']) ? '0' : '1');
});

add_action('admin_enqueue_scripts', function ($hook) {
  $screen = get_current_screen();
  if (!$screen || $screen->post_type !== 'project' || !in_array($hook, array('post.php', 'post-new.php'), true)) return;
  wp_enqueue_media();
  wp_add_inline_script('media-editor', "
    jQuery(function ($) {
      $(document).on('click', '.ampro-images .ampro-pick', function () {
        var box = $(this).closest('.ampro-images'), input = box.find('input');
        var frame = wp.media({ title: 'Choose photos', multiple: 'add', library: { type: 'image' } });
        frame.on('open', function () {
          var sel = frame.state().get('selection');
          input.val().split(',').filter(Boolean).forEach(function (id) { sel.add(wp.media.attachment(id)); });
        });
        frame.on('select', function () {
          var items = frame.state().get('selection').toJSON();
          input.val(items.map(function (a) { return a.id; }).join(','));
          box.find('.ampro-thumbs').html(items.map(function (a) {
            var u = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url);
            return '<img src=\"' + u + '\" style=\"width:80px;height:80px;object-fit:cover;border-radius:4px\">';
          }).join(''));
        });
        frame.open();
      });
      $(document).on('click', '.ampro-images .ampro-clear', function () {
        var box = $(this).closest('.ampro-images');
        box.find('input').val(''); box.find('.ampro-thumbs').empty();
      });
    });
  ");
});

/* Admin list: type, city and permission at a glance. */
add_filter('manage_project_posts_columns', function ($cols) {
  $date = $cols['date'];
  unset($cols['date']);
  return $cols + array('ampro_type' => 'Type', 'ampro_city' => 'City', 'ampro_ok' => 'Permission', 'date' => $date);
});
add_action('manage_project_posts_custom_column', function ($col, $id) {
  if ($col === 'ampro_type') echo esc_html(get_post_meta($id, '_ampro_type', true));
  if ($col === 'ampro_city') echo esc_html(get_post_meta($id, '_ampro_city', true));
  if ($col === 'ampro_ok') echo ampro_project_ok($id) ? '✓' : '<span class="dashicons dashicons-hidden"></span> No — hidden';
}, 10, 2);
