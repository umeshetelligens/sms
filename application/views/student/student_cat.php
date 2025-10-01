<?php
$this->load->view('common/header');


?>

<div id="content" class="card-box overhidden">

<form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

     <div class="inputForm">
        <?php
            $this->load->view('common/form_heading_msg');
        ?>
         <input type="button" class="btn btn-primary pull-right" style="margin-right: 5px;" onclick="tableToExcel('testTable', 'Student')" value="Export"  />
     <table class ="table" id="testTable" >
		<thead>
			<th>#</th>
			<th>Class</th>
			<th>Section</th>
			<?php foreach($category_master as $r) { ?>
				<th><?php echo $r['category_name']; ?></th>
			<?php } ?>
			<th>Total</th>
		</thead>
		<tbody>
		<?php 
		$i=1;
		$r_tol = 0;
		$ttl_f =0;
		$ttl_s =0;
		foreach($category_report as $g) { 
		$r_tol = 0; ?>
			<tr>
				<td><?php echo $i++; ?></td>
				<td><?php echo $g['class_name']; ?></td>
				<td><?php echo $g['section_name']; ?></td>
				<?php foreach($category_master as $r) { ?>
				<td><?php echo $g[$r['category_name']]; $r_tol +=  $g[$r['category_name']];  ?></td>
			<?php } ?>
				<td><?php echo $r_tol; ?></td>
			</tr>
			
		<?php } ?>
		</tbody>
	  </table>
        


      </div>
</form>

</div>
<?php
$this->load->view('common/footer');
?>



<script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>


