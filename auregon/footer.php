<?php
/**
 * @package Bravis-Themes
 */
?>
</div><!-- #main -->
<?php if(!is_404()) { ?>
    <?php auregon()->footer->getFooter(); ?>
<?php } ?>
<?php do_action( 'pxl_anchor_target') ?>
</div><!-- #wapper -->
<?php wp_footer(); ?>
</body>
</html>
