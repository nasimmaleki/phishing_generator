<!DOCTYPE html>
<html lang="en">
<head>
  <title>Mentors</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

  <link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
  <script src="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
    
    
    


</head>
<body style="background-color:">

	<div class="container-fluid" style="width:800px;height:100%;padding-top: 40px;background-color:lightgray">

		<h2 style="padding-left:37%">Mentors</h2><hr>

		<form class="form-horizontal" method="post" action="/applications/mentors" style="padding:20px">
		  
		  {!! csrf_field() !!}

		  <div class="form-group">
		    <label style="text-align:left" style="text-align:left" class="control-label col-sm-8" for="name">Name</label>
		    <div  class="col-sm-4">
		      <input type="text" name="name" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="email">Email</label>
		    <div class="col-sm-4">
		      <input type="email" name="email" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="phone">Phone Number</label>
		    <div class="col-sm-4">
		      <input type="text" name="phone" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="linkedin">Linkedin Page</label>
		    <div class="col-sm-4">
		      <input type="text" name="linkedin" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="job_title">Job Title</label>
		    <div class="col-sm-4">
		      <input type="text" name="job_title" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="professional_experience">What is your professional experience?</label>
		    <div class="col-sm-4">
		      <input type="text" name="professional_experience" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="educational_background">What is your educational background?</label>
		    <div class="col-sm-4">
		      <input type="text" name="educational_background" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="motivation">What are your motivations for becoming a mentor?</label>
		    <div class="col-sm-4">
		      <input type="text" name="motivation" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
			<div>
			  <label style="text-align:left" class="control-label col-sm-8" for="language">What languages do you speak?</label>
			  <select class="form-control" name="language">
			    <option value="Persian">Persian</option>
			    <option value="English">English</option>
			    <option value="Turkish">Turkish</option>
			    <option value="Hindi">Hindi</option>
			    <option value="Arabic">Arabic</option>
			    <option value="German">German</option>
			    <option value="Other">Other</option>
			  </select>
			</div>
		  </div>

			<div class="form-group">
				<label style="text-align:left" class="control-label col-sm-8" for="interests">What fields interest you? </label>	
				<select class="form-control" name="interests[]" id="interests" multiple>
					<?php
						$interests = ['Information & Communications Technology', 'Health Healthcare and Medical', 'Water', 'Non for profit organization', 'Education', 'Economic empowerment', 'Environmental sustainability (water, energy, climate change)', 'Gender equality'];
						$i = 1;
						 foreach($interests as $interest)
							echo '<option value='.$i++.'>'.$interest.'</option>';
					?>
					
				</select>
			</div>		  

		  <div class="form-group">
			<div>
			  <label style="text-align:left" class="control-label col-sm-8" for="experience">How many years of experience do you have?</label>
			  <select class="form-control" name="experience">
			    <option value="0-3">0-3 years</option>
			    <option value="3-6">3-6 years</option>
			    <option value="6-9">6-9 years</option>
			    <option value="+10">+10 years</option>
			  </select>
			</div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="hear_about">How did you hear about Tehran Hub?</label>
		    <div class="col-sm-4">
		      <input type="text" name="hear_about" class="form-control" placeholder="">
		    </div>
		  </div>

			<center>
			  	 <div class="form-group"> 
			    	 <div class="col-sm-offset-2 col-sm-4">
			     	 	<button type="submit" class="btn btn-default">Submit</button>
			   		 </div>
			 	 </div>
			</center>


		</form>

	</div>

</body>

	<script>
		$('#interests').select2({
			//no need to ; 
			//ajax : { dataType url delay}
			placeholder: 'Choose a tag',
			// tags: true
		});
	</script>
</html>