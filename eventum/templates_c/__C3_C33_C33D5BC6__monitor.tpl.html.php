<?php /* Smarty version 2.6.26, created on 2013-11-15 12:43:10
         compiled from manage/monitor.tpl.html */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('block', 't', 'manage/monitor.tpl.html', 14, false),array('function', 'html_radios', 'manage/monitor.tpl.html', 104, false),)), $this); ?>
<table width="100%" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" border="0" cellspacing="0" cellpadding="1" align="center">
<tr>
  <td>
  <table bgcolor="#FFFFFF" width="100%" cellspacing="1" cellpadding="2" border="0">
    <?php echo '
    <script type="text/javascript">
    <!--
    function validateForm(f) {
      var field, field1, field2;

      field1 = getFormElement(f, \'diskcheck[status]\', 0);
      field2 = getFormElement(f, \'diskcheck[partition]\');
      if (field1.checked && isWhitespace(field2.value)) {
        alert(\''; ?>
<?php $this->_tag_stack[] = array('t', array('escape' => 'js')); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Please fill proper partition path<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?><?php echo '\');
        selectField(f, \'diskcheck[partition]\');
        return false;
      }
      return true;
    }

    function disableDiskcheckFields(f, bool)
    {
        if (bool) {
            var bgcolor = \'#CCCCCC\';
        } else {
            var bgcolor = \'#FFFFFF\';
        }
        var field = getFormElement(f, \'diskcheck[partition]\');
        field.disabled = bool;
        field.style.backgroundColor = bgcolor;
    }

    window.onload = function() {
      var f = getForm(\'monitor_setup_form\');
      var field1 = getFormElement(f, \'diskcheck[status]\', 0);
      disableDiskcheckFields(f, !field1.checked);
    }
    //-->
    </script>
    '; ?>

    <form name="monitor_setup_form" onSubmit="return validateForm(this);" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>
">
    <input type="hidden" name="cat" value="update">
    <tr>
    <td colspan="2" class="default">
      <b><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Monitor Setup<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></b>
    </td>
    </tr>
    <?php if ($this->_tpl_vars['result'] != ""): ?>
    <tr>
    <td colspan="2" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" align="center" class="error">
      <?php if ($this->_tpl_vars['result'] == -1): ?>
      <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>ERROR: The system doesn't have the appropriate permissions to create the configuration file in the setup directory<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
      (<?php echo $this->_tpl_vars['app_config_path']; ?>
). <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Please contact your local system administrator and ask for write privileges on the provided path.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
      <?php elseif ($this->_tpl_vars['result'] == -2): ?>
      <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>ERROR: The system doesn't have the appropriate permissions to update the configuration file in the setup directory<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
      (<?php echo $this->_tpl_vars['app_setup_file']; ?>
). <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Please contact your local system administrator and ask for write privileges on the provided filename.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
      <?php elseif ($this->_tpl_vars['result'] == 1): ?>
      <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Thank you, the setup information was saved successfully.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
      <?php endif; ?>
    </td>
    </tr>
    <?php endif; ?>
    <tr>

    <td width="120" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" class="default_white">
      <b><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Check Disk Space:<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></b>
    </td>
    <td bgcolor="<?php echo $this->_tpl_vars['light_color']; ?>
" class="default">
      <table>
      <tr>
        <td colspan="2" class="default_white">
        <input type="radio" name="diskcheck[status]" value="enabled" id="diskcheck[status].enabled" <?php if ($this->_tpl_vars['setup']['monitor']['diskcheck']['status'] == 'enabled'): ?>checked<?php endif; ?> onClick="disableDiskcheckFields(this.form, false);">
        <label for="diskcheck[status].enabled">
          <a id="link" class="link"><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Enabled<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></a>
        </label>
        &nbsp;&nbsp;
        <input type="radio" name="diskcheck[status]" value="disabled" id="diskcheck[status].disabled" <?php if ($this->_tpl_vars['setup']['monitor']['diskcheck']['status'] != 'enabled'): ?>checked<?php endif; ?> onClick="disableDiskcheckFields(this.form, true);">
        <label for="diskcheck[status].disabled">
          <a id="link" class="link"><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Disabled<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></a>
        </label>
        </td>
      </tr>
      <tr>
        <td width="100" class="default" align="right">
        <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Partition:<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>&nbsp;
        </td>
        <td width="80%">
        <input type="text" name="diskcheck[partition]" value="<?php echo $this->_tpl_vars['setup']['monitor']['diskcheck']['partition']; ?>
" class="default">
        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "error_icon.tpl.html", 'smarty_include_vars' => array('field' => "diskcheck[partition]")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
        <span class="small_default"><?php $this->_tag_stack[] = array('t', array('escape' => false,'1' => "<b>/</b>")); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>(default %1)<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></span>
        </td>
      </tr>
      </table>
    </td>
    </tr>

    <td width="120" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" class="default_white">
      <b><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Check Paths:<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></b>
    </td>
    <td bgcolor="<?php echo $this->_tpl_vars['light_color']; ?>
" class="default">
      <table>
      <tr>
        <td class="default" width="120">
        <?php echo smarty_function_html_radios(array('name' => 'paths[status]','options' => $this->_tpl_vars['enable_disable'],'selected' => $this->_tpl_vars['setup']['monitor']['paths']['status'],'separator' => '<br/>'), $this);?>

        </td>
        <td>
          <span class="small_default">
          <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Whether to check permissions of directories and config files.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
          </span><br />
        </td>
      </tr>
      </table>
    </td>
    </tr>

    <td width="120" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" class="default_white">
      <b><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Check IRC Bot:<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></b>
    </td>
    <td bgcolor="<?php echo $this->_tpl_vars['light_color']; ?>
" class="default">
      <table>
      <tr>
        <td class="default" width="120">
        <?php echo smarty_function_html_radios(array('name' => 'ircbot[status]','options' => $this->_tpl_vars['enable_disable'],'selected' => $this->_tpl_vars['setup']['monitor']['ircbot']['status'],'separator' => '<br/>'), $this);?>

        </td>
        <td>
          <span class="small_default">
          <?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Whether to check if IRC Bot is running.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>
          </span><br />
        </td>
      </tr>
      </table>
    </td>
    </tr>

    <tr>
    <td colspan="2" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" align="center">
      <input class="button" type="submit" value="<?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Update Setup<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>">
      <input class="button" type="reset" value="<?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Reset<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>">
    </td>
    </tr>
    </form>
  </table>
  </td>
</tr>
</table>