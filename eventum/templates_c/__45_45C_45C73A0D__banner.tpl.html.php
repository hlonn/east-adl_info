<?php /* Smarty version 2.6.26, created on 2013-11-13 20:32:21
         compiled from help/banner.tpl.html */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('block', 't', 'help/banner.tpl.html', 10, false),)), $this); ?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
      <table width="100%" border="0" cellspacing="0" cellpadding="4" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
">
        <tr>
          <td class="default_white">
            <b><?php echo $this->_tpl_vars['application_title']; ?>
</b>
          </td>
          <td align="right" class="default_white">
            <b><a href="javascript:window.close();" class="white_link"><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Close Window<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></a></b>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>