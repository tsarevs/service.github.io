
  <footer>
    <div class="container">
      <div class="row">
        <ul>
          <li>
            <span>©<?php echo date('Y'); ?>, <?php echo __( 'АВОН КОСМЕТИК КАЗАХСТАН ЛИМИТЕД', 'avon' ); ?></span>
          </li>
          <li>
            <a href="https://my.avon.kz/pravila-usloviya" target="_blank"><?php echo __( 'ПРАВИЛА УСЛОВИЯ', 'avon' ); ?></a>
          </li>
          <li>
            <a href="https://my.avon.kz/konfidentsial-nost-" target="_blank"><?php echo __( 'КОНФИДЕНЦИАЛЬНОСТЬ', 'avon' ); ?></a>
          </li>
          <li>
            <ul>
              <li><a href="http://vk.com/avonkazahstan" class="fab vk" target="_blank"></a></li>
              <li><a href="https://www.facebook.com/AvonKazahstan" class="fab fb" target="_blank"></a></li>
              <li><a href="https://www.youtube.com/user/AvonCosmeticsKZ" class="fab youtube" target="_blank"></a></li>
              <li><a href="https://instagram.com/avonkazakhstan/" class="fab instagram" target="_blank"></a></li>
              <!-- <li><a href="https://ok.ru/avonkazahstan" class="fab ok" target="_blank"></a></li> -->
              <li><a href="https://t.me/kzavoninfobot" class="fab telegram" target="_blank"></a></li>
            </ul>
          </li>
          <li class="lang">
            <?php $languages = icl_get_languages('skip_missing=1');
            if(ICL_LANGUAGE_CODE=='ru'){
              echo '<a href="'.$languages['kz']['url'].'">ҚАЗАҚША<img src="'.get_template_directory_uri().'/img/kz.png"></a>';
            }else if(ICL_LANGUAGE_CODE=='kz'){
              echo '<a href="'.$languages['ru']['url'].'">РУССКИЙ<img src="'.get_template_directory_uri().'/img/ru.png"></a>';
            }?>
          </li>
        </ul>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
<!-- W3TC-include-css -->
</body>
</html>
