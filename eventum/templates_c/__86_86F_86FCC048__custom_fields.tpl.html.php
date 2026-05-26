<?php /* Smarty version 2.6.26, created on 2013-12-02 09:08:09
         compiled from custom_fields.tpl.html */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('block', 't', 'custom_fields.tpl.html', 21, false),array('function', 'get_innerhtml', 'custom_fields.tpl.html', 26, false),array('function', 'cycle', 'custom_fields.tpl.html', 34, false),array('function', 'get_display_style', 'custom_fields.tpl.html', 35, false),array('modifier', 'count', 'custom_fields.tpl.html', 26, false),array('modifier', 'escape', 'custom_fields.tpl.html', 41, false),array('modifier', 'activateLinks', 'custom_fields.tpl.html', 41, false),array('modifier', 'nl2br', 'custom_fields.tpl.html', 41, false),array('modifier', 'intval', 'custom_fields.tpl.html', 43, false),array('modifier', 'formatCustomValue', 'custom_fields.tpl.html', 44, false),)), $this); ?>

<?php echo '
<script type="text/javascript">
<!--
function updateCustomFields(issue_id)
{
    var features = \'width=560,height=460,top=30,left=30,resizable=yes,scrollbars=yes,toolbar=no,location=no,menubar=no,status=no\';
    var customWin = window.open(\'custom_fields.php?issue_id=\' + issue_id, \'_custom_fields\', features);
    customWin.focus();
}
//-->
</script>
'; ?>

<table width="100%" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
" border="0" cellspacing="0" cellpadding="1" align="center">
  <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>
">
  <tr>
    <td width="100%">
      <table bgcolor="#FFFFFF" width="100%" cellspacing="1" cellpadding="2" border="0">
        <tr>
          <td class="default" nowrap>
            <b><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Custom Fields<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></b>
          </td>
          <td align="right" class="default">
         [ <a class="link" href="#top"><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Back to Top<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></a> ]
            <?php if ($this->_tpl_vars['browser']['ie5up'] || $this->_tpl_vars['browser']['ns6up'] || $this->_tpl_vars['browser']['gecko'] || $this->_tpl_vars['browser']['safari'] || $this->_tpl_vars['browser']['opera5up']): ?>
            [ <a id="custom_fields_link" class="link" href="javascript:void(null);" onClick="toggleVisibility('custom_fields');"><?php echo smarty_function_get_innerhtml(array('element_name' => 'custom_fields','total' => count($this->_tpl_vars['custom_fields'])), $this);?>
</a> ]
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <table width="100%" cellpadding="2" cellspacing="1">
              <?php unset($this->_sections['i']);
$this->_sections['i']['name'] = 'i';
$this->_sections['i']['loop'] = is_array($_loop=$this->_tpl_vars['custom_fields']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['i']['show'] = true;
$this->_sections['i']['max'] = $this->_sections['i']['loop'];
$this->_sections['i']['step'] = 1;
$this->_sections['i']['start'] = $this->_sections['i']['step'] > 0 ? 0 : $this->_sections['i']['loop']-1;
if ($this->_sections['i']['show']) {
    $this->_sections['i']['total'] = $this->_sections['i']['loop'];
    if ($this->_sections['i']['total'] == 0)
        $this->_sections['i']['show'] = false;
} else
    $this->_sections['i']['total'] = 0;
if ($this->_sections['i']['show']):

            for ($this->_sections['i']['index'] = $this->_sections['i']['start'], $this->_sections['i']['iteration'] = 1;
                 $this->_sections['i']['iteration'] <= $this->_sections['i']['total'];
                 $this->_sections['i']['index'] += $this->_sections['i']['step'], $this->_sections['i']['iteration']++):
$this->_sections['i']['rownum'] = $this->_sections['i']['iteration'];
$this->_sections['i']['index_prev'] = $this->_sections['i']['index'] - $this->_sections['i']['step'];
$this->_sections['i']['index_next'] = $this->_sections['i']['index'] + $this->_sections['i']['step'];
$this->_sections['i']['first']      = ($this->_sections['i']['iteration'] == 1);
$this->_sections['i']['last']       = ($this->_sections['i']['iteration'] == $this->_sections['i']['total']);
?>
              <?php echo smarty_function_cycle(array('values' => $this->_tpl_vars['cycle'],'assign' => 'row_color'), $this);?>

              <tr id="custom_fields<?php echo $this->_sections['i']['iteration']; ?>
" <?php echo smarty_function_get_display_style(array('element_name' => 'custom_fields','total' => count($this->_tpl_vars['custom_fields'])), $this);?>
 <?php if ($this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['hide_when_no_options'] == 1 && $this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['value'] == ''): ?>style="display: none"<?php endif; ?>>
                <td bgcolor="<?php if ($this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['fld_min_role'] > $this->_tpl_vars['roles']['customer']): ?><?php echo $this->_tpl_vars['internal_color']; ?>
<?php else: ?><?php echo $this->_tpl_vars['cell_color']; ?>
<?php endif; ?>" class="default_white">
                  <nobr><b><?php echo $this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['fld_title']; ?>
:</b>&nbsp;</nobr>
                </td>
                <td class="default" width="100%" bgcolor="<?php echo $this->_tpl_vars['row_color']; ?>
">
                  <?php if ($this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['fld_type'] == 'textarea'): ?>
                    <?php echo ((is_array($_tmp=((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['value'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('activateLinks', true, $_tmp, 'link') : Link_Filter::activateLinks($_tmp, 'link')))) ? $this->_run_mod_handler('nl2br', true, $_tmp) : smarty_modifier_nl2br($_tmp)); ?>

                  <?php else: ?>
                    <?php $this->assign('issue_id', ((is_array($_tmp=$_GET['id'])) ? $this->_run_mod_handler('intval', true, $_tmp) : intval($_tmp))); ?>
                    <?php echo ((is_array($_tmp=$this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['value'])) ? $this->_run_mod_handler('formatCustomValue', true, $_tmp, $this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['fld_id'], $this->_tpl_vars['issue_id']) : Custom_Field::formatValue($_tmp, $this->_tpl_vars['custom_fields'][$this->_sections['i']['index']]['fld_id'], $this->_tpl_vars['issue_id'])); ?>

                  <?php endif; ?>
                </td>
              </tr>
              <?php endfor; else: ?>
              <tr id="custom_fields1" <?php echo smarty_function_get_display_style(array('element_name' => 'custom_fields','total' => count($this->_tpl_vars['custom_fields'])), $this);?>
>
                <td colspan="2" bgcolor="<?php echo $this->_tpl_vars['light_color']; ?>
" align="center" class="default">
                  <i><?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>No custom fields could be found.<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?></i>
                </td>
              </tr>
              <?php endif; ?>
              <?php if ($this->_tpl_vars['current_role'] > $this->_tpl_vars['roles']['reporter'] && $this->_tpl_vars['custom_fields'] != ""): ?>
              <tr>
                <td align="center" colspan="2" bgcolor="<?php echo $this->_tpl_vars['cell_color']; ?>
">
                  <input class="button" type="button" value="<?php $this->_tag_stack[] = array('t', array()); $_block_repeat=true;smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], null, $this, $_block_repeat);while ($_block_repeat) { ob_start(); ?>Update<?php $_block_content = ob_get_contents(); ob_end_clean(); $_block_repeat=false;echo smarty_block_t($this->_tag_stack[count($this->_tag_stack)-1][1], $_block_content, $this, $_block_repeat); }  array_pop($this->_tag_stack); ?>" onClick="updateCustomFields(<?php echo ((is_array($_tmp=$_GET['id'])) ? $this->_run_mod_handler('intval', true, $_tmp) : intval($_tmp)); ?>
);">
                </td>
              </tr>
              <?php endif; ?>
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
  </form>
</table>
