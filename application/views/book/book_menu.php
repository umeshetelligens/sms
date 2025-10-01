
<ul class="nav nav-tabs custom-nav-0"> 
	
	<li class="<?php echo ($this->uri->segment('2')=='almirah' || $this->uri->segment('2')=='add_almirah' || $this->uri->segment('2')=='edit_almirah')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/almirah"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Manage Almirah</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='rack')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/rack"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Manage Rack</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='listing')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/listing"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Manage Book</span> 
	</a> 
	</li> 
<!--	<li class="<?php echo ($this->uri->segment('2')=='upload')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/upload"> 
	<span class="visible-xs"><i class="fa fa-home"></i></span> 
	<span class="hidden-xs">Upload Books</span> 
	</a> 
	</li> -->
	<li class="<?php echo ($this->uri->segment('2')=='damagelisting')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/damagelisting"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Manage Damaged</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='discardlisting')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/discardlisting"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Manage Discarded Book</span> 
	</a> 
	</li> 
	<li class="<?php echo ($this->uri->segment('2')=='issue')?'active':'' ?>"> 
	<a href="<?php echo SITE_ROOT_URL?>/book/issue"> 
	<span class="visible-xs"><i class="fa fa-user"></i></span> 
	<span class="hidden-xs">Manage Issue/Return Book</span> 
	</a> 
	</li> 
</ul>


<!--



<div class="row" style="margin-left: 1px; margin-bottom: 12px;">
	<div class="btn-group"> 
		<i class="dropdown-arrow dropdown-arrow-inverse"></i>
		<button class="btn btn-sm btn-primary"><i class="fa fa-bar-chart-o"></i>Book</button>
		<button class="btn btn-sm dropdown-toggle btn-primary" data-toggle="dropdown"> <span class="caret"></span> 
		</button>
		<ul class="dropdown-menu">
			<li class="">
				<a href="<?php echo SITE_ROOT_URL;?>/book/listing" class="bg-light-blue"><i class="fa fa-columns"></i>All Books</a>                         
			</li>
			<li class="">
				<a href="<?php echo SITE_ROOT_URL;?>/book/damagelisting"><i class="fa fa-bookmark"></i> Damaged Books</a>                         
			</li>
			<li class="">
				<a href="<?php echo SITE_ROOT_URL;?>/book/discardlisting"><i class="fa fa-bookmark"></i> Discarded Books</a>                         
			</li>               
		</ul>
</div>
	<a href="<?php echo SITE_ROOT_URL;?>/library/addmember/" class="btn btn-sm btn-info"><i class="fa fa-user"></i> Library Members</a>
	<a href="<?php echo SITE_ROOT_URL;?>/book/issue" class="btn btn-sm btn-info"><i class="fa fa-user"></i> Issue &amp; Return Books</a>

	<div class="btn-group" style="display:none;"> 
		<i class="dropdown-arrow dropdown-arrow-inverse"></i>
		<button type="button" class="btn btn-info btn-sm"> <i class="fa fa-users"></i> MIS Reports</button>
		<button class="btn dropdown-toggle btn btn-info btn-sm" data-toggle="dropdown"> 
			<span class="caret"></span> 
			
		</button>
		<ul class="dropdown-menu dropdown-inverse">

			<li>
				<a href="/Books/catalog/"><i class="fa fa-fw fa-user"></i> View Catalog</a> 	</li>
				<li><a href="/BookDetails/defaulter/1/"><i class="fa fa-fw fa-user"></i> Student Defaulters</a> </li>
				<li><a href="/BookDetails/fdefaulter/1/"><i class="fa fa-fw fa-user"></i> Faculty Defaulters</a> </li>
				<li><a href="/BookDetails/edefaulter/1/"><i class="fa fa-fw fa-user"></i> Staff Defaulters</a> </li>

				<li>
					<a href="/BookDetails/dailytransection/1/"><i class="fa fa-fw fa-exchange"></i> Daily Transaction </a>                            </li>
					<li>
						<a href="/BookDetails/datereport/1/"><i class="fa fa-fw fa-exchange"></i>Date Wise Issued Books</a>                            </li>
						<li>
							<a href="/BookDetails/classreport/1/"><i class="fa fa-fw fa-exchange"></i>Class Wise Issued Books </a>                            </li>

							<li>
								<a href="/BookDetails/booktrackm/1/"><i class="fa fa-fw fa-exchange"></i> Book Search By MFN </a>                            </li>
								<li>
									<a href="/BookDetails/booktracki/1/"><i class="fa fa-fw fa-exchange"></i> Book Search By ISBN </a>                            </li>
									<li>
										<a href="/BookDetails/booktracka/1/"><i class="fa fa-fw fa-exchange"></i> Book Search By Author </a>                            </li>
										<li>
											<a href="/BookDetails/booktrackp/1/"><i class="fa fa-fw fa-exchange"></i> Book Search By Publisher</a>                            </li>
											<li>
												<a href="/BookDetails/booktrackac/1/"><i class="fa fa-fw fa-exchange"></i> Book Search By Accession No</a>                            </li>


											</ul>
										</div>
									</div>
									-->