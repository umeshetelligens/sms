<?php
$this->load->view('common/header');
include 'book_menu.php';
?>
<style>
.dataTables_filter input {
   color: black;
}
</style>
<div id="content" class="box box-primary box-custom-0">
<div class="panel-body">   
	<?php
	$this->load->view('common/form_heading_msg');
    //$this->load->view('common/search');
	?>
	<div class="tableList">
		<?php
		if(check_module_action_access($actionLists, 'book/add')){
			  echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
			$this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/book/add','class'=>'addIcon','label'=>'Add'))));
			 echo '</div>'; 
		} ?>
		<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0" id="book-list">
			<thead>
				<tr class="headrow">
					<th>S.N.</th>
					<th>Almirah</th>
					<th>Rack</th>
					<th>Accession No</th>
					<th>MFN</th>
					<th>ISBN</th>
					<th>Name</th>
					<th>Publisher</th>
					<th>Author</th>
					<th width="200px">Action</th>      
				</tr>
			</thead>
			<tbody></tbody>
		</table>

		
	</div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>


<script type="text/javascript">
 
var table;
 
$(document).ready(function() {
 
    //datatables
    table = $('#book-list').DataTable({ 
 
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
 
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo SITE_ROOT_URL('book/getallbook')?>",
            "type": "POST"
        },
 
        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ 0,7 ], //first column / numbering column
            "orderable": false, //set not orderable
        },
        ],
 
    });
 
});
</script>
