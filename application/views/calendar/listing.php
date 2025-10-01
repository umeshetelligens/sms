<?php
$this->load->view('common/header');


?>
  <input type ="hidden" id="user_type" value = "<?php echo $userType; ?>" >
<div id="content" class="box box-primary">
<div class="panel-body">

    <div class="container">
    <div class="row">
    <div class="col-md-12">
    <h1>Calendar</h1>
    <div id="calendar"></div>

    </div>
    </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Add Calendar Event</h4>
      </div>
      <div class="modal-body">
          <form method="post" action = "<?php echo SITE_ROOT_URL?>/calendar/add_event"  class = "form-horizontal" >
		  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

      <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Event Name</label>
                <div class="col-md-8 ui-front">
                    <input type="text" class="form-control" name="name" value="" required>
                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Description</label>
                <div class="col-md-8 ui-front">
                    <input type="text" class="form-control" name="description" required>
                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Start Date</label>
                <div class="col-md-8 input-group date">
                    <input type="text" class="form-control form_datetime1" name="start_date" id="start_date" required>
                     <label class="input-group-addon btn" for="start_date"><span class="fa fa-calendar"></span></label> 
                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">End Date</label>
                <div class="col-md-8 input-group date">
                    <input type="text" class="form-control" id="end_date" name="end_date" required>
                    <label class="input-group-addon btn"  for="end_date"><span class="fa fa-calendar"></span></label> 

                </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-primary" value="Add Event">
        </form>
      </div>
    </div>
  </div>
</div>

    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Update Calendar Event</h4>
      </div>
      <div class="modal-body">
     <form  method="post" action = "<?php echo SITE_ROOT_URL?>/calendar/edit_event"  class = "form-horizontal" >
      <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Event Name</label>
                <div class="col-md-8 ui-front">
                    <input type="text" class="form-control" name="name" value="" id="name" required>
                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Description</label>
                <div class="col-md-8 ui-front">
                    <input type="text" class="form-control" name="description" id="description" required>
                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">Start Date</label>
                <div class="col-md-8  input-group date">
                    <input required type="text" class="form-control" name="start_date" id="start_date1">
                    <label class="input-group-addon btn" for="start_date1"><span class="fa fa-calendar"></span></label> 

                </div>
        </div>
        <div class="form-group">
                <label for="p-in" class="col-md-4 label-heading">End Date</label>
                <div class="col-md-8  input-group date">
                    <input type="text" required class="form-control form_datetime4" name="end_date" id="end_date1">
                    <label class="input-group-addon btn" for="end_date1"><span class="fa fa-calendar"></span></label> 
                </div>
        </div>
        <div class="form-group">
                    <label for="p-in" class="col-md-4 label-heading">Delete Event</label>
                    <div class="col-md-8">
                        <input type="checkbox" name="delete" value="1">
                    </div>
            </div>
            <input type="hidden" name="eventid" id="event_id" value="0" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-primary" value="Update Event">
      </form>
      </div>
    </div>
  </div>
</div>

<?php
$this->load->view('common/footer');
?>
    
  <link rel="stylesheet" href="<?php echo SITE_ROOT_URL?>/scripts/fullcalendar/fullcalendar.min.css" />
<script src="<?php echo SITE_ROOT_URL?>/scripts/fullcalendar/lib/moment.min.js"></script>
<script src="<?php echo SITE_ROOT_URL?>/scripts/fullcalendar/fullcalendar.min.js"></script>
<script src="<?php echo SITE_ROOT_URL?>/scripts/fullcalendar/gcal.js"></script>   
<script type="text/javascript">
$(document).ready(function() {

    var date_last_clicked = null;
	  var user_type = $('#user_type').val();

    $('#calendar').fullCalendar({
      
        eventSources: [
           {
           events: function(start, end, timezone, callback) {
                $.ajax({
                    url: '<?php echo SITE_ROOT_URL?>/calendar/get_events',
                    dataType: 'json',
                    data: {
                        // our hypothetical feed requires UNIX timestamps
                        start: start.unix(),
                        end: end.unix()
                    },
                    success: function(msg) {
                     
                        var events = msg.events;
                        callback(events);
                    }
                });
              }
            },
        ],
		
        dayClick: function(date, jsEvent, view) {
			if(user_type == 1)
			{
            date_last_clicked = $(this);
            $(this).css('background-color', '#bed7f3');
            $('#addModal').modal();
			}
        },
       eventClick: function(event, jsEvent, view) {
		   if(user_type == 1)
			{
          $('#name').val(event.title);
          $('#description').val(event.description);
          $('#start_date1').val(moment(event.start).format('YYYY-MM-DD HH:mm'));
          if(event.end) {
            $('#end_date1').val(moment(event.end).format('YYYY-MM-DD HH:mm'));
          } else {
            $('#end_date1').val(moment(event.start).format('YYYY-MM-DD HH:mm'));
          }
          $('#event_id').val(event.id);
          $('#editModal').modal();
			}
       },
		
    });
});
</script>

<script type="text/javascript">
       

var start_date;
         $("#start_date").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:false,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d h:i',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               start_date = $("#start_date").val();
                                                           }
                                                           });
        $("#end_date").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:false,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d h:i',
                     onClose: function(current_time, $input){
                            var end_date = $("#end_date").val();
                            if(start_date>end_date){
                                $("#end_date").val('');
                                   alert('Please select correct date');

                             }
             }
              });
  

var start_date1;
         $("#start_date1").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:false,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d h:i',
                     minDate: 0,
                     roundTime: 'ceil',
                     onChangeDateTime: function(dp,$input){
                               start_date = $("#start_date1").val();
                                                           }
                                                           });
        $("#end_date1").datetimepicker({
                     timepicker:true,
                     closeOnDateSelect:false,
                     closeOnTimeSelect: true,
                     initTime: true,
                     format: 'Y-m-d h:i',
                     onClose: function(current_time, $input){
                            var end_date1 = $("#end_date1").val();
                            if(start_date1>end_date1){
                                $("#end_date1").val('');
                                   alert('Please select correct date');

                             }
             }
              });
</script> 
