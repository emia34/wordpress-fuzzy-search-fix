function iman_fuzzy_search( $search, $wp_query ) {

global $wpdb;

// فقط روی سرچ فرانت‌اند

if ( is_admin() || ! $wp_query->is_search() ) {

return $search;

}

$q = $wp_query->query_vars;

if ( empty( $q[‘s’] ) ) {

return $search;

}

$n = ! empty( $q[‘exact’] ) ? ” : ‘%’;

$search = ”;

$searchand = ”;

// ترم‌های جستجو

foreach ( (array) $q[‘search_terms’] as $term ) {

$term = esc_sql( $wpdb->esc_like( $term ) );

// جستجو هم روی متن عادی، هم روی نسخه‌ای که فاصله‌ها حذف شده

$search .= $searchand . “(

{$wpdb->posts}.post_title LIKE ‘{$n}{$term}{$n}’

OR {$wpdb->posts}.post_content LIKE ‘{$n}{$term}{$n}’

OR REPLACE({$wpdb->posts}.post_title, ‘ ‘, ”) LIKE ‘{$n}{$term}{$n}’

OR REPLACE({$wpdb->posts}.post_content, ‘ ‘, ”) LIKE ‘{$n}{$term}{$n}’

)”;

$searchand = ‘ AND ‘;

}

if ( ! empty( $search ) ) {

$search = ” AND ({$search}) “;

}

return $search;

}

add_filter( ‘posts_search’, ‘iman_fuzzy_search’, 10, 2 );
