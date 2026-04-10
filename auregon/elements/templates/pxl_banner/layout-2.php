<?php
$uid = $widget->get_id() . '-' . uniqid();
$widget_id = $uid;
$settings = $widget->get_settings_for_display();

$render_icon_area = function($settings, $pos, $default_content_callback, $x, $y, $w, $h) {
    $type_key = 'icon_type_' . $pos;
    $icon_key = 'icon_' . $pos;
    $image_key = 'icon_image_' . $pos;
    
    $has_icon = false;
    if (isset($settings[$type_key]) && $settings[$type_key] === 'icon' && !empty($settings[$icon_key]['value'])) {
        $has_icon = true;
    } elseif (isset($settings[$type_key]) && $settings[$type_key] === 'image' && !empty($settings[$image_key]['id'])) {
        $has_icon = true;
    }

    if ($has_icon) {
        // Render ForeignObject
        echo '<foreignObject x="' . esc_attr($x) . '" y="' . esc_attr($y) . '" width="' . esc_attr($w) . '" height="' . esc_attr($h) . '">';
        echo '<div class="pxl-banner-icon-inner pxl-flex-middle pxl-flex-center" style="width:100%;height:100%;display:flex;justify-content:center;align-items:center;">';
        if ($settings[$type_key] === 'icon') {
            \Elementor\Icons_Manager::render_icon($settings[$icon_key], ['aria-hidden' => 'true']);
        } else {
             echo wp_get_attachment_image($settings[$image_key]['id'], 'full');
        }
        echo '</div>';
        echo '</foreignObject>';
    } else {
        // Render Default Content via Callback
        if (is_callable($default_content_callback)) {
            $default_content_callback();
        }
    }
};
?>
<div class="pxl-banner">
      <svg class="pxl-svg-hero" width="576" height="417" viewBox="0 0 576 417" fill="none" xmlns="http://www.w3.org/2000/svg">
        <mask id="mask0_<?php echo esc_attr($uid); ?>" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="576" height="417">
          <path d="M576 0H0V416.727H576V0Z" fill="white"/>
        </mask>
        <g mask="url(#mask0_<?php echo esc_attr($uid); ?>)">
          <!-- Connecting Lines -->
          <path d="M193.001 224.872H315.411" stroke="white" stroke-opacity="0.88" stroke-width="3" stroke-dasharray="9 9"/>
          <path d="M335.687 231.643V273.024" stroke="white" stroke-opacity="0.88" stroke-width="3" stroke-dasharray="9 9"/>
          <path d="M335.687 178.225V207.567" stroke="white" stroke-opacity="0.88" stroke-width="3" stroke-dasharray="9 9"/>

          <!-- LEFT ICON -->
          <path d="M185.491 177.472H102.884C99.151 177.472 96.125 180.504 96.125 184.244V267.005C96.125 270.744 99.151 273.776 102.884 273.776H185.491C189.224 273.776 192.25 270.744 192.25 267.005V184.244C192.25 180.504 189.224 177.472 185.491 177.472Z" fill="#5B58E7" fill-opacity="0.1" stroke="url(#paint0_linear_<?php echo esc_attr($uid); ?>)" stroke-width="2"/>
          <?php
          $render_icon_area($settings, 'left', function() use ($uid) {
          ?>
          <g>
            <path d="M159.367 221.569C158.673 218.047 156.78 214.875 154.012 212.596C151.243 210.316 147.771 209.071 144.188 209.072C138.219 209.072 133.036 212.465 130.454 217.431C127.419 217.76 124.612 219.2 122.572 221.476C120.532 223.752 119.405 226.704 119.405 229.762C119.405 236.61 124.961 242.176 131.796 242.176H158.644C164.344 242.176 168.97 237.542 168.97 231.831C168.97 226.369 164.737 221.941 159.367 221.569ZM158.644 238.038H131.796C127.232 238.038 123.536 234.335 123.536 229.762C123.536 225.521 126.695 221.983 130.888 221.548L133.098 221.321L134.13 219.355C135.08 217.503 136.522 215.949 138.296 214.865C140.071 213.781 142.109 213.209 144.188 213.21C149.598 213.21 154.266 217.058 155.319 222.376L155.939 225.48L159.098 225.707C160.65 225.812 162.106 226.501 163.172 227.638C164.236 228.774 164.833 230.272 164.839 231.831C164.839 235.245 162.051 238.038 158.644 238.038Z" fill="white"/>
            <path opacity="0.3" d="M159.89 225.709L156.558 225.475L155.904 222.278C155.372 219.618 153.913 217.222 151.775 215.5C149.638 213.777 146.956 212.835 144.188 212.834C139.701 212.834 135.65 215.264 133.56 219.144L132.471 221.169L130.141 221.403C128.009 221.635 126.041 222.629 124.614 224.195C123.186 225.762 122.402 227.789 122.409 229.888C122.409 234.599 126.308 238.415 131.121 238.415H159.432C163.026 238.415 165.966 235.537 165.966 232.019C165.966 228.715 163.309 225.923 159.89 225.709Z" fill="white" fill-opacity="0.17"/>
            <path d="M335.652 237.217C342.477 237.217 348.009 231.674 348.009 224.837C348.009 218 342.477 212.458 335.652 212.458C328.828 212.458 323.296 218 323.296 224.837C323.296 231.674 328.828 237.217 335.652 237.217Z" stroke="white" stroke-width="2"/>
            <path d="M335.652 230.977C339.037 230.977 341.781 228.228 341.781 224.837C341.781 221.446 339.037 218.697 335.652 218.697C332.268 218.697 329.524 221.446 329.524 224.837C329.524 228.228 332.268 230.977 335.652 230.977Z" fill="white"/>  
        </g>
          <?php
          }, 96, 177, 96, 96);
          ?>

          <!-- RIGHT ICON -->
          <path d="M376.991 81.1686H294.383C290.651 81.1686 287.625 84.2002 287.625 87.9399V170.701C287.625 174.441 290.651 177.472 294.383 177.472H376.991C380.724 177.472 383.75 174.441 383.75 170.701V87.9399C383.75 84.2002 380.724 81.1686 376.991 81.1686Z" stroke="url(#paint2_linear_<?php echo esc_attr($uid); ?>)" stroke-width="2"/>
          <?php
          $render_icon_area($settings, 'right', function() use ($uid) {
          ?>
          <g>
            <path opacity="0.3" d="M351.458 125.047C351.458 131.488 346.241 139.559 336.156 148.883L335.312 149.635L334.467 148.857C324.382 139.559 319.166 131.488 319.166 125.047C319.166 115.423 326.171 108.254 335.312 108.254C344.452 108.254 351.458 115.397 351.458 125.047Z" fill="white" fill-opacity="0.11"/>
            <path d="M350.237 124.851C350.237 115.839 343.645 109.458 335.312 109.458C326.978 109.458 320.386 115.839 320.386 124.851C320.386 130.661 325.236 138.358 335.312 147.544C345.387 138.358 350.237 130.661 350.237 124.851ZM335.312 104.492C345.759 104.492 355.212 112.487 355.212 124.851C355.212 133.094 348.571 142.852 335.312 154.149C322.052 142.852 315.411 133.094 315.411 124.851C315.411 112.487 324.864 104.492 335.312 104.492Z" fill="white"/>
            <path d="M334.936 130.825C338.254 130.825 340.944 128.13 340.944 124.806C340.944 121.482 338.254 118.787 334.936 118.787C331.618 118.787 328.928 121.482 328.928 124.806C328.928 128.13 331.618 130.825 334.936 130.825Z" fill="white" fill-opacity="0.88"/>
        <path d="M335.652 237.217C342.477 237.217 348.009 231.674 348.009 224.837C348.009 218 342.477 212.458 335.652 212.458C328.828 212.458 323.296 218 323.296 224.837C323.296 231.674 328.828 237.217 335.652 237.217Z" stroke="white" stroke-width="2"/>
            <path d="M335.652 230.977C339.037 230.977 341.781 228.228 341.781 224.837C341.781 221.446 339.037 218.697 335.652 218.697C332.268 218.697 329.524 221.446 329.524 224.837C329.524 228.228 332.268 230.977 335.652 230.977Z" fill="white"/> 
        </g>
          <?php
          }, 287, 81, 96, 96);
          ?>

          <!-- SMALL RIGHT ICON -->
          <path d="M376.24 273.776H293.632C289.9 273.776 286.874 276.808 286.874 280.547V363.308C286.874 367.048 289.9 370.08 293.632 370.08H376.24C379.973 370.08 382.999 367.048 382.999 363.308V280.547C382.999 276.808 379.973 273.776 376.24 273.776Z" stroke="url(#paint1_linear_<?php echo esc_attr($uid); ?>)" stroke-width="2"/>
          <?php
          $render_icon_area($settings, 'small_right', function() use ($uid) {
          ?>
          <g>
            <path opacity="0.3" d="M351.458 317.654C351.458 324.096 346.241 332.166 336.156 341.49L335.312 342.242L334.467 341.465C324.382 332.166 319.166 324.096 319.166 317.654C319.166 308.03 326.171 300.862 335.312 300.862C344.452 300.862 351.458 308.005 351.458 317.654Z" fill="white" fill-opacity="0.24"/>
            <path d="M350.237 317.459C350.237 308.446 343.645 302.065 335.312 302.065C326.978 302.065 320.386 308.446 320.386 317.459C320.386 323.269 325.236 330.965 335.312 340.152C345.387 330.965 350.237 323.269 350.237 317.459ZM335.312 297.1C345.759 297.1 355.212 305.094 355.212 317.459C355.212 325.702 348.571 335.459 335.312 346.756C322.052 335.459 315.411 325.702 315.411 317.459C315.411 305.094 324.864 297.1 335.312 297.1Z" fill="white"/>
            <path d="M334.936 323.433C338.254 323.433 340.944 320.738 340.944 317.414C340.944 314.09 338.254 311.395 334.936 311.395C331.618 311.395 328.928 314.09 328.928 317.414C328.928 320.738 331.618 323.433 334.936 323.433Z" fill="white" fill-opacity="0.88"/>
            <path d="M335.652 237.217C342.477 237.217 348.009 231.674 348.009 224.837C348.009 218 342.477 212.458 335.652 212.458C328.828 212.458 323.296 218 323.296 224.837C323.296 231.674 328.828 237.217 335.652 237.217Z" stroke="white" stroke-width="2"/>
            <path d="M335.652 230.977C339.037 230.977 341.781 228.228 341.781 224.837C341.781 221.446 339.037 218.697 335.652 218.697C332.268 218.697 329.524 221.446 329.524 224.837C329.524 228.228 332.268 230.977 335.652 230.977Z" fill="white"/>
          </g>
          <?php
          }, 286, 273, 96, 96);
          ?>
          <mask id="mask1_295_3975" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="-96" y="-16" width="768" height="482">
            <path d="M1.51239 -14.7589H-94.9988V81.9315H1.51239V-14.7589Z" stroke="url(#paint3_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M1.51239 81.0599H-94.9988V177.75H1.51239V81.0599Z" stroke="url(#paint4_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M97.1535 -14.7589H0.642334V81.9315H97.1535V-14.7589Z" stroke="url(#paint5_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M97.1535 81.0599H0.642334V177.75H97.1535V81.0599Z" stroke="url(#paint6_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M1.51239 176.878H-94.9988V273.569H1.51239V176.878Z" stroke="url(#paint7_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M1.51239 272.696H-94.9988V369.387H1.51239V272.696Z" stroke="url(#paint8_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M97.1535 176.878H0.642334V273.569H97.1535V176.878Z" stroke="url(#paint9_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M97.1535 272.696H0.642334V369.387H97.1535V272.696Z" stroke="url(#paint10_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M192.793 -14.7589H96.2822V81.9315H192.793V-14.7589Z" stroke="url(#paint11_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M192.793 81.0599H96.2822V177.75H192.793V81.0599Z" stroke="url(#paint12_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M288.434 -14.7589H191.923V81.9315H288.434V-14.7589Z" stroke="url(#paint13_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M288.434 81.0599H191.923V177.75H288.434V81.0599Z" stroke="url(#paint14_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M192.793 272.696H96.2822V369.387H192.793V272.696Z" stroke="url(#paint15_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M288.434 176.878H191.923V273.569H288.434V176.878Z" stroke="url(#paint16_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M288.434 272.696H191.923V369.387H288.434V272.696Z" stroke="url(#paint17_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M1.51239 368.515H-94.9988V465.205H1.51239V368.515Z" stroke="url(#paint18_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M97.1535 368.515H0.642334V465.205H97.1535V368.515Z" stroke="url(#paint19_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M192.793 368.515H96.2822V465.205H192.793V368.515Z" stroke="url(#paint20_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M288.434 368.515H191.923V465.205H288.434V368.515Z" stroke="url(#paint21_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M384.078 -14.7589H287.566V81.9315H384.078V-14.7589Z" stroke="url(#paint22_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M384.078 81.0599H287.566V177.75H384.078V81.0599Z" stroke="url(#paint23_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M479.719 -14.7589H383.208V81.9315H479.719V-14.7589Z" stroke="url(#paint24_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M479.719 81.0599H383.208V177.75H479.719V81.0599Z" stroke="url(#paint25_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M384.078 176.878H287.566V273.569H384.078V176.878Z" stroke="url(#paint26_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M384.078 272.696H287.566V369.387H384.078V272.696Z" stroke="url(#paint27_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M479.719 176.878H383.208V273.569H479.719V176.878Z" stroke="url(#paint28_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M479.719 272.696H383.208V369.387H479.719V272.696Z" stroke="url(#paint29_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M575.357 -14.7589H478.846V81.9315H575.357V-14.7589Z" stroke="url(#paint30_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M575.357 81.0599H478.846V177.75H575.357V81.0599Z" stroke="url(#paint31_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M670.999 -14.7589H574.488V81.9315H670.999V-14.7589Z" stroke="url(#paint32_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M670.999 81.0599H574.488V177.75H670.999V81.0599Z" stroke="url(#paint33_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M575.357 176.878H478.846V273.569H575.357V176.878Z" stroke="url(#paint34_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M575.357 272.696H478.846V369.387H575.357V272.696Z" stroke="url(#paint35_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M670.999 176.878H574.488V273.569H670.999V176.878Z" stroke="url(#paint36_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M670.999 272.696H574.488V369.387H670.999V272.696Z" stroke="url(#paint37_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M384.078 368.515H287.566V465.205H384.078V368.515Z" stroke="url(#paint38_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M479.719 368.515H383.208V465.205H479.719V368.515Z" stroke="url(#paint39_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M575.357 368.515H478.846V465.205H575.357V368.515Z" stroke="url(#paint40_radial_295_3975)" stroke-opacity="0.69"/>
            <path d="M670.999 368.515H574.488V465.205H670.999V368.515Z" stroke="url(#paint41_radial_295_3975)" stroke-opacity="0.69"/>
          </mask>
          <g mask="url(#mask1_295_3975)">
            <g filter="url(#filter0_f_295_3975)">
              <path d="M254.581 12.4503C345.135 12.4503 418.546 85.9954 418.546 176.72C418.546 267.444 345.135 340.989 254.581 340.989C164.027 340.989 90.6172 267.444 90.6172 176.72C90.6173 85.9955 164.027 12.4505 254.581 12.4503Z" fill="#F3F3F3" fill-opacity="0.38" stroke="#F2F0FF"/>
            </g>
            <g filter="url(#filter1_f_295_3975)">
              <path d="M-125.414 193.772C-8.31556 193.772 86.6135 288.876 86.6135 406.194C86.6133 523.512 -8.31567 618.615 -125.414 618.615C-242.512 618.615 -337.44 523.512 -337.44 406.194C-337.44 288.876 -242.512 193.772 -125.414 193.772Z" fill="#5B58E7" fill-opacity="0.2" stroke="#F2F0FF"/>
            </g>
            <g filter="url(#filter2_f_295_3975)">
              <path d="M309.402 242.676C403.275 242.676 479.375 318.916 479.375 412.965C479.375 507.014 403.275 583.254 309.402 583.254C215.53 583.253 139.431 507.014 139.431 412.965C139.431 318.917 215.53 242.677 309.402 242.676Z" fill="#9492FF" fill-opacity="0.1" stroke="#F2F0FF"/>
            </g>
          </g>
        </g>
        <defs>
          <filter id="filter0_f_<?php echo esc_attr($uid); ?>" x="-159.883" y="-238.05" width="828.928" height="829.539" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
            <feGaussianBlur stdDeviation="125" result="effect1_foregroundBlur_<?php echo esc_attr($uid); ?>"/>
          </filter>
          <filter id="filter1_f_<?php echo esc_attr($uid); ?>" x="-587.94" y="-56.7278" width="925.053" height="925.843" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
            <feGaussianBlur stdDeviation="125" result="effect1_foregroundBlur_<?php echo esc_attr($uid); ?>"/>
          </filter>
          <filter id="filter2_f_<?php echo esc_attr($uid); ?>" x="-111.069" y="-7.82361" width="840.944" height="841.577" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
            <feGaussianBlur stdDeviation="125" result="effect1_foregroundBlur_<?php echo esc_attr($uid); ?>"/>
          </filter>
          <linearGradient id="paint0_linear_<?php echo esc_attr($uid); ?>" x1="144.188" y1="176.72" x2="144.353" y2="292.38" gradientUnits="userSpaceOnUse">
            <stop stop-color="#6C6C6C"/>
            <stop offset="1" stop-color="#A194F9"/>
          </linearGradient>
          <linearGradient id="paint1_linear_<?php echo esc_attr($uid); ?>" x1="334.936" y1="273.024" x2="335.101" y2="388.684" gradientUnits="userSpaceOnUse">
            <stop stop-color="#626262"/>
            <stop offset="1" stop-color="#A194F9"/>
          </linearGradient>
          <linearGradient id="paint2_linear_<?php echo esc_attr($uid); ?>" x1="335.687" y1="80.4162" x2="335.852" y2="196.076" gradientUnits="userSpaceOnUse">
            <stop stop-color="#E9E9FF" stop-opacity="0.33"/>
            <stop offset="1" stop-color="#A194F9"/>
          </linearGradient>
          <radialGradient id="paint3_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-46.7432 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint4_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-46.7432 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint5_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(48.8979 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint6_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(48.8979 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.0001" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint7_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-46.7432 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint8_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-46.7432 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint9_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(48.8979 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint10_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(48.8979 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint11_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(144.538 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint12_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(144.538 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint13_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(240.178 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint14_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(240.178 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint15_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(144.538 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint16_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(240.178 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint17_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(240.178 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint18_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-46.7432 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint19_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(48.8979 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint20_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(144.538 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint21_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(240.178 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint22_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(335.822 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint23_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(335.822 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint24_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(431.463 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint25_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(431.463 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint26_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(335.822 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint27_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(335.822 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint28_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(431.463 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint29_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(431.463 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint30_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(527.101 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint31_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(527.101 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint32_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(622.744 33.5863) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint33_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(622.744 129.405) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint34_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(527.101 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint35_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(527.101 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint36_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(622.744 225.223) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint37_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(622.744 321.042) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint38_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(335.822 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint39_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(431.463 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint40_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(527.101 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
          <radialGradient id="paint41_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(622.744 416.86) rotate(90) scale(48.3452 48.2556)">
            <stop stop-color="#F2F0FF"/>
            <stop offset="0.504808" stop-color="#A3A2AB"/>
            <stop offset="1" stop-color="#1F1F1F"/>
          </radialGradient>
        </defs>
      </svg>
</div>