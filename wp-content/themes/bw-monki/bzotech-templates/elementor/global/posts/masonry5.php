<?php
namespace Elementor;
use Bzotech_Template;
$type_active_temp = $type_active;
$column_temp = $column;
extract($settings);
$type_active = $type_active_temp;
$column = $column_temp;

$slug = $item_style;
if($view == 'grid' && $type_active == 'list'){
    $view = $type_active;
    $slug = $item_list_style;
}
$attr = array(
    'item_wrap'         => $item_wrap,
    'item_inner'        => $item_inner,
    'type_active'       => $type_active,
    'button_icon_pos'   => $button_icon_pos,
    'button_icon'       => $button_icon,
    'button_text'       => $button_text,
    'column'            => $column,
    'item_style'        => $item_style,
    'item_list_style'   => $item_list_style,
    'view'              => $view,
    'thumbnail_hover_animation'     => $thumbnail_hover_animation,
    /*------------------*/
    'item_thumbnail'    => $item_thumbnail,
    'size'              => $size,
    'item_title'        => $item_title,
    'item_excerpt'      => $item_excerpt,
    'excerpt'           => $excerpt,
    'item_meta'         => $item_meta,
    'item_meta_select'  => $item_meta_select,
    'item_button'       => $item_button,
    /*------------------*/
    'item_thumbnail_list'    => $item_thumbnail_list,
    'size_list'              => $size_list,
    'item_title_list'        => $item_title_list,
    'item_excerpt_list'      => $item_excerpt_list,
    'excerpt_list'           => $excerpt_list,    
    'item_meta_list'         => $item_meta_list,
    'item_meta_select_list'  => $item_meta_select_list,
    'item_button_list'       => $item_button_list,
);
$wdata->add_render_attribute( 'elbzotech-wrapper', 'class', 'style-hv-underline blog-'.$view.'-post-item-'.$slug);

if($show_top_filter == 'yes')
echo bzotech_get_template('top-filter','',array('style'=>$type_active,'number'=>$number,'count_query'=>$post_query->found_posts,'show_number'=>$show_number,'show_type'=>$show_type,'column_style_type'=>$column_style_type));
$dem=1;
$dem_grid=0;
?>
<?php echo '<div '.$wdata->get_render_attribute_string( 'elbzotech-wrapper' ).'>';?>
    <?php echo '<div '.$wdata->get_render_attribute_string( 'elbzotech-inner' ).'>';?>
        <?php 
        if($post_query->have_posts()) {
            while($post_query->have_posts()) {
                $post_query->the_post();
                $template = '';

                if ($dem % $count_query == 5) echo '<div class="column-post-masonry item-col-4 col-list"><h2 class=heading-blog-h12>Recent News</h2>';
                if ($dem == 1) echo '<div class="column-post-masonry item-col-8 col-block1"><div class="item-post-main">'; 
                if ($dem == 2) echo '<div class="col-block2">'; 
                bzotech_get_template_post('grid/grid', $item_style, $attr, true);
                if ($dem == $count_query || $dem == 1 || $dem == 4) echo '</div>'; 
                if ($dem == 4) echo '</div>';

                $dem = $dem+1;
                $dem_grid = $dem_grid+1;
            }
        }
        ?>
    </div>
    <?php
    if($pagination == 'load-more' && $max_page > 1){
        $data_load = array(
            "args"        => $args,
            "attr"        => $attr,
            );
        $data_loadjs = json_encode($data_load);
        echo    '<input type="hidden" name="load-more-post-ajax-nonce" class="load-more-post-ajax-nonce" value="' . wp_create_nonce( 'load-more-post-ajax-nonce' ) . '" /><div class="btn-loadmore">
                    <a href="#" class="blog-loadmore loadmore elbzotech-bt-default elbzotech-bt-medium" 
                        data-load="'.esc_attr($data_loadjs).'" data-paged="1" 
                        data-maxpage="'.esc_attr($max_page).'">
                        '.esc_html__("Load more",'bw-monki').'
                    </a>
                </div>';
    }
    if($pagination == 'pagination') bzotech_paging_nav($post_query,'',true);
    ?>
</div>