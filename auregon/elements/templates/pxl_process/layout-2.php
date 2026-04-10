<div class="pxl-process pxl-process2 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner">
        <?php if(!empty($settings['step2'])) : ?>
            <div class="pxl-item--step">
                <?php echo esc_attr($settings['step2']); ?>
            </div>
        <?php endif; ?>
        <<?php echo esc_attr($settings['title_tag']); ?> class="pxl-item--title el-empty"><?php echo pxl_print_html($settings['title2']); ?></<?php echo esc_attr($settings['title_tag']); ?>>
        <div class="pxl-item--description el-empty"><?php echo pxl_print_html($settings['desc2']); ?></div>
    </div>
</div>