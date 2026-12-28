<div class="row">
  <div class="bigSearch">
    <form method="get" action="<?php echo home_url( '/' ) ?>">
      <input type="text" name="s" class="search-input" value="<?php if(is_search()){the_search_query();}else{echo __( 'Текст запроса', 'avon' );} ?>" onfocus="if(this.value == '<?php if(is_search()){the_search_query();}else{echo __( 'Текст запроса', 'avon' );} ?>') { this.value = ''; }" onblur="if(this.value == '') { this.value = '<?php if(is_search()){the_search_query();}else{echo __( 'Текст запроса', 'avon' );} ?>'; }">
      <button type="submit" class="search-btn fa"></button>
    </form>
  </div>
</div>
