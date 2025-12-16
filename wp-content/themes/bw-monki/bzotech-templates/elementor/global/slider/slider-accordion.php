<?php
namespace Elementor;
extract($settings); 
use Bzotech_Template;
$setting_slider = 'data-width="'.$accordion_slider_width.'" data-height="'.$accordion_slider_height.'" data-openon="'.$accordion_slider_openon.'" data-responsivemode="'.$accordion_slider_responsivemode.'" data-visiblepanels="'.$accordion_slider_visiblepanels['size'].'" data-autoplay="'.$accordion_slider_autoplay.'" data-startpanel="'.$accordion_slider_startpanel.'"';
?>
<?php echo '<div class="wrap-accordion-slider"><div class="accordion-slider" '.$setting_slider.' >';?>
        <?php echo '<div class="as-panels">';?>
            <?php 
            foreach (  $slider_accordion as $key => $item ) {
                $wdata->add_render_attribute( 'elbzotech-item-slider-'.$style.'-'.$key, 'class', 'as-panel elementor-repeater-item-'.$item['_id'] );
                echo '<div '.$wdata->get_render_attribute_string( 'elbzotech-item-slider-'.$style.'-'.$key ).'>';
                    if(!empty($item['image']['url'])) {
                        if($item['link']['is_external']) $wdata->add_render_attribute( 'img-link', 'target', "_blank");
                        if($item['link']['nofollow']) $wdata->add_render_attribute( 'img-link', 'rel', "nofollow");
                        $a_tag = 'div';
                        if($item['link']['url']) {
                            $wdata->add_render_attribute( 'img-link', 'href', $item['link']['url']);
                            $a_tag = 'a';
                        }
                        $style_bg = bzotech_add_html_attr('background-image: url('.$item['image']['url'].')');
                        echo '<'.$a_tag.' class="accordion-slider-img" '.$wdata->get_render_attribute_string('img-link').' '.$style_bg.'>';                       
                        
                        echo '<img class="as-background" data-src="'.$item['image']['url'].'" data-retina="'.$item['image']['url'].'"/>';
                        echo '</'.$a_tag.'>';
                    }
                    if(!empty($item['title']))
                    echo ' <h3 class="panel-title as-layer font-medium color-white font-title as-vertical panel-counter as-opened" 
                         data-position="bottomLeft" data-horizontal="20" data-vertical="20">'.$item['title'].'</h3>';
                   
                echo '</div>';

                $wdata->remove_render_attribute( 'img-link', 'target', "_blank" );
                $wdata->remove_render_attribute( 'img-link', 'rel', "nofollow");
                $wdata->remove_render_attribute( 'img-link', 'href', $item['link']['url']);
                $wdata->remove_render_attribute( 'img-link', 'href', $item['image']['url']);
                $wdata->remove_render_attribute( 'elbzotech-item', 'class', 'elementor-repeater-item-'.$item['_id'] );
            }
                ?>
        </div>
    </div>
</div>
    