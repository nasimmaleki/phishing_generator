<!DOCTYPE html>
<html lang="en">
<head>
  <title>Entrepreneurs</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
  <link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
  <script src="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
  
</head>
<body background="/STDS-10.jpg">

	<div class="container-fluid" style="width:800px;height:100%;padding-top: 40px;background-color:lightgray">
		
		<h2 style="padding-left:37%">Entrepreneurs</h2><hr>
		<form class="form-horizontal" method="post" action="/applications/entrepreneurs" style="padding:20px">
		  
		  {!! csrf_field() !!}
		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founder_name">Founder's name?</label>
		    <div class="col-sm-4">
		      <input type="text" name="founder_name" class="form-control" placeholder="">
		    </div>
		  </div>
		  
		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founder_email">Founder's email address? </label>
		    <div class="col-sm-4"> 
		      <input type="email" name="founder_email" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founder_phone">Founder's phone number?</label>
		    <div class="col-sm-4">
		      <input type="text" name="founder_phone" class="form-control" placeholder="">
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founder_address">Founder's address?</label>
		    <div class="col-sm-4">
		      <textarea name="founder_address" class="form-control" placeholder=""> </textarea>
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founder_organization"> Founder's institution/organization? If you're a graduating student, write the name of your institution. If you are part of a company/organization, write its name. If you don't have any, just leave blank. </label>
		    <div class="col-sm-4">
		      <input type="text" name="founder_organization" class="form-control" placeholder="">
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="founders_number">How many founders are there?</label>
		    <div class="col-sm-4">
		      <input type="number" name="founders_number" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="cofounders">Please give basic information of maximum 3 OTHER co-founders*. If less than three, leave the remaining blank
 
*OTHER than the founder you previously stated 
</label>
		    <div class="col-sm-4">
		      <textarea type="number" name="cofounders" class="form-control" placeholder=""></textarea>
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="startup_name">The name of your startup/venture:</label>
		    <div class="col-sm-4">
		      <input type="text" name="startup_name" class="form-control" placeholder="">
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="product_description">Give a brief description of your product/service </label>
		    <div class="col-sm-4">
		      <input type="text" name="product_description" class="form-control" placeholder="">
		    </div>
		  </div>


		  <div class="form-group">
		  <label style="text-align:left" class="control-label col-sm-8" for="fund"> Have you raised any capital/funds for your venture?</label>
			<div class="radio">
			  <label style="text-align:left"><input type="radio" value=1 name="fund">yes</label>
			  <label style="text-align:left"><input type="radio" value=0 name="fund">No</label>
			</div>
		  </div>

		  <div class="form-group">
			<div>
			  <label style="text-align:left" for="work_time">How long have the co-founders worked together on a common project? *
 
Work together on a past project or employment falls under the ambit of this query. </label>
			  <select class="form-control" name="work_time">
			    <option value="Never">Never</option>
			    <option value="Less than a year">Less than a year</option>
			    <option value="More than a year">More than a year</option>
			  </select>
			</div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="skills"> How do the co-founder's skills and experiences complement each other for this business? </label>
		    <div class="col-sm-4">
		      <input type="text" name="skills" class="form-control" placeholder="">
		    </div>
		  </div>


		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="tehran">Is the founding team willing to be based in Tehran for the 4 month duration of the project? *</label>
		    <div class="col-sm-4">
		      <input type="text" name="tehran" class="form-control" placeholder="">
		    </div>
		  </div>
		
		  <div class="form-group">
		  <label style="text-align:left" class="control-label col-sm-8" for="incorporated">Are you already incorporated?</label>
			<div class="radio">
			  <label style="text-align:left"><input type="radio" value=1 name="incorporated">Yes, we are</label>
			  <label style="text-align:left"><input type="radio" value=0 noame="incorporated">No , we are not</label>
			</div>
		  </div>

		<div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="cash">How much cash has been invested in this project thus far? *
 
Please enter a number in PKR. No service contribution in exchange for equity or similar deals</label>
		    <div class="col-sm-4">
		      <input type="number" name="cash" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="time">How much time has the team spent on this venture in months? *
 
Give a numerical value IN MONTHS</label>
		    <div class="col-sm-4">
		      <input type="number" name="time" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
			<div>
			  <label style="text-align:left" for="employees">What is the total number of employees - including founders - working on this venture?</label>
			  <select class="form-control" name="employees">
			    <option value="1-5">1 - 5</option>
			    <option value="5-10">5 - 10</option>
			    <option value="+10">+ 10</option>
			  </select>
			</div>
		  </div>		  

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="find_customers">How do you find customers or plan to find customers in the future? *</label>
		    <div class="col-sm-4">
		      <input type="text" name="find_customers" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="distribute">How do you plan to distribute your product/service to your customers? </label>
		    <div class="col-sm-4">
		      <input type="text" name="distribute" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="market_size">What is the size of your target market? :</label>
		    <div class="col-sm-4">
		      <input type="text" name="market_size" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="customer_problems">What are the major customer problems and needs that you are trying to address?</label>
		    <div class="col-sm-4">
		      <input type="text" name="customer_problems" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="demo">Do you have a website with a demo/mockup or a link to a video of your product/service (under one minute)? </label>
		    <div class="col-sm-4">
		      <input type="text" name="demo" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
			<div>
			  <label style="text-align:left" for="business_progress_id">What kind of progress has your business made?:</label>
			  <select class="form-control" name="business_progress_id">
			    <option value="1">Conducted prospective customer interview/survey</option>
			    <option value="2">Developed concept/prototype</option>
			    <option value="3">Customer validation done</option>
			    <option value="4">Launched product/service</option>
			    <option value="5">Generating revenue</option>
			    <option value="6">Growing/expanding market</option>
			  </select>
			</div>
		  </div>	

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="measure">How did you measure your project's above mentioned progress? *
 
i.e. if you have a non-revenue customer traction, what is the metric you are using for measuring? If you have revenue, is it recurring? Is it growing</label>
		    <div class="col-sm-4">
		      <input type="text" name="measure" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="appeal">Why did this idea appeal to you and your team?</label>
		    <div class="col-sm-4">
		      <input type="text" name="appeal" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="competition">Do you have any competition in your market space? Who are they? What makes you different from them? *
 </label>
		    <div class="col-sm-4">
		      <input type="text" name="competition" class="form-control" placeholder="">
		    </div>
		  </div>	

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="revenue">What is your revenue model? How will you collect money from your customers?</label>
		    <div class="col-sm-4">
		      <input type="text" name="revenue" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="expenses">What are your current monthly operating expenses to keep this venture afloat? *
 
Toman</label>
		    <div class="col-sm-4">
		      <input type="number" name="expenses" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="revenue_earned">During its lifespan, how much revenue has your project earned you? *
 
Toman
If you're pre-revenue, just write '0' </label>
		    <div class="col-sm-4">
		      <input type="number" name="revenue_earned" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="revenue_24month">How much revenue will your business generate in the next 24 months? </label>
		    <div class="col-sm-4">
		      <input type="number" name="revenue_24month" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="users_24month">How many users/customers will your business have in the next 24 months? </label>
		    <div class="col-sm-4">
		      <input type="number" name="users_24month" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="last_month_earned"> In the time span of the last month, how much cash has your project earned you? *
 
Toman
If you're pre-revenue, just write '0' </label>
		    <div class="col-sm-4">
		      <input type="number" name="last_month_earned" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="raise_money">Do you intend to raise money in the future? When and how much? </label>
		    <div class="col-sm-4">
		      <input type="text" name="raise_money" class="form-control" placeholder="">
		    </div>
		  </div>

		  <div class="form-group">
		    <label style="text-align:left" class="control-label col-sm-8" for="raise_money_useage"> If you're looking to raise money, what do you intend to use it for? 
 
Please provide a high level breakup </label>
		    <div class="col-sm-4">
		      <input type="text" name="raise_money_useage" class="form-control" placeholder="">
		    </div>
		  </div>	  		  		  		  		  	  		  		  
		  
		  <div class="form-group"> 
		    <div class="col-sm-offset-2 col-sm-4">
		      <button type="submit" class="btn btn-default">Submit</button>
		    </div>
		  </div>
		
		</form>

	</div>

</body>
</html>