<?php
$time_to = $settings['time_to'];
?>
<div class="pxl-countdown layout-<?php echo esc_attr($settings['layout']) ?>">
    <div class="pxl-countdown-container font-smooth d-flex-wrap gx-40 gx-md-50 gx-xl-80 align-items-center justify-content-center" data-time="<?php echo esc_attr($time_to); ?>">
        <div class="time-item col-6 col-sm-auto">
            <div class="time-item-inner">
                <div class="day inner-number"></div>
                <div class="inner-text"><?php echo esc_html__('Days', 'adsett') ?></div>
            </div>
        </div>
        <div class="time-item col-6 col-sm-auto">
            <div class="time-item-inner">
                <div class="hour inner-number"></div>
                <div class="inner-text"><?php echo esc_html__('Hours', 'adsett') ?></div>
            </div>
        </div>
        <div class="time-item col-6 col-sm-auto">
            <div class="time-item-inner">
                <div class="minute inner-number"></div>
                <div class="inner-text"><?php echo esc_html__('Minutes', 'adsett') ?></div>
            </div>
        </div>
        <div class="time-item col-6 col-sm-auto">
            <div class="time-item-inner">
                <div class="second inner-number"></div>
                <div class="inner-text"><?php echo esc_html__('Seconds', 'adsett') ?></div>
            </div>
        </div>
    </div>
</div>