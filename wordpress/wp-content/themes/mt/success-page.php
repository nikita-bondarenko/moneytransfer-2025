<?php

/*
 * Template Name: Сообщение после успешной отправки
 */
get_header();
?>
<div class="success-message container flex items-center justify-center flex-col">
    <h1 class="title-secondary ">
Спасибо!
    </h1>
    <p style="margin-top: 16px; " class=" text-[28px] leading-[128%] font-medium text-center  lg:text-[24px]  md:text-[16px]  ">Ваша заявка успешно отправлена. Мы свяжемся с&nbsp;вами в&nbsp;ближайшее время</p>
    <a style="margin-top: 44px; " href="/"
        class="button-prime hover:bg-interactive-hover-secondary w-[320px] h-[72px] flex items-center justify-center rounded-[40px] bg-interactive-blue text-txt-white text-[22px] font-semibold leading-[140%] lg:w-[266px] lg:h-[60px] lg:text-[16px] s:text-[14px] shrink-0 mr-[20px] lg:mr-[11px] md:mr-0 md:w-[227px] s:w-full">Вернуться
        на главную</a>
</div>

<div>
    <?php get_footer(); ?>