<!DOCTYPE html>
<html lang="en">
<head>
  <title>Membershipds</title>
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

    <h2 style="padding-left:37%">Memberships</h2><hr>

		<form class="form-horizontal" method="post" action="/applications/memberships" style="padding:20px">
		  {!! csrf_field() !!}


      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="firstname">Firstname</label>
        <div class="col-sm-4">
          <input type="text" name="firstname" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="lastname">Lastname</label>
        <div class="col-sm-4">
          <input type="text" name="lastname" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="idea_name">Name of your Idea, venture/ company/ organization</label>
        <div class="col-sm-4">
          <input type="text" name="idea_name" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="website">Your website/ blog</label>
        <div class="col-sm-4">
          <input type="text" name="website" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="email">Email</label>
        <div class="col-sm-4">
          <input type="email" name="email" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="phone">Phone number</label>
        <div class="col-sm-4">
          <input type="text" name="phone" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="about">Tell us a bit about yourself</label>
        <div class="col-sm-4">
          <input type="text" name="about" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="main_field">What sector/ field you are currently involved in? (Main)</label>
        <div class="col-sm-4">
          <input type="text" name="main_field" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="other_fields">other_fields</label>
        <div class="col-sm-4">
          <input type="text" name="other_fields" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="idea_describe">Please shortly describe your enterprise / work / project / idea</label>
        <div class="col-sm-4">
          <input type="text" name="idea_describe" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" for="develompent_stage_id">At what stage of development is your enterprise/project? (Select one) </label> 
        <select class="form-control" name="develompent_stage_id" id="interests">
          <?php
            $stages = ['Intention formation', 'Idea development', 'Prototyping', 'Start-up initiative', 'Running operations', 'Impact scaling', 'General interest'];
            $i = 1;
             foreach($stages as $stage)
              echo '<option value='.$i++.'>'.$stage.'</option>';
          ?>
          
        </select>
      </div>

      <div class="form-group">
        <label style="text-align:left" for="why_id">Why do you want to be a member of Tehran Hub? </label> 
        <select class="form-control" name="why_id" id="interests">
          <?php
            $whies = ['Ideas & Inspiration', 'Knowledge about social entrepreneurships', 'Collaboration partners', 'Promote my enterprise', 'Build my social network', 'Joining great events', 'Global Impact Hub network', 'Booking meeting', 'you make the best parties', 'Other'];
            $i = 1;
             foreach($whies as $why)
              echo '<option value='.$i++.'>'.$why.'</option>';
          ?>
          
        </select>
      </div>        

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="offer">What do you feel you can offer to Tehran Hub community? (Skills, services etc.)</label>
        <div class="col-sm-4">
          <input type="text" name="offer" class="form-control" placeholder="">
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="have_been">Have you been to the Tehran Hub before?</label>
        <div class="radio">
          <label style="text-align:left"><input type="radio" value=1 name="have_been">yes</label>
          <label style="text-align:left"><input type="radio" value=0 name="have_been">No</label>
        </div>
      </div>

      <div class="form-group">
        <label style="text-align:left" class="control-label col-sm-8" for="grow">What else are you looking for at Tehran Hub to grow your activities/project/idea? </label>
        <div class="col-sm-4">
          <input type="text" name="grow" class="form-control" placeholder="">
        </div>
      </div>

      <label style="text-align:left" class="control-label col-sm-8" for="grow">Please rank each item according to its importance. </label>
      <?php 

        // $names = ['ideas', 'learning', 'collaboration', 'environment', 'support', 'opportunities', 'connecting', 'impact', 'events', 'booking'];
        // foreach ($names as $name)
        //   {
        //     echo '<div class="form-group">
        //       <div>
        //           <label style="text-align:left" for="'.$name.'">employees:</label>
        //           <select class="form-control" name="'.$name.'">
        //             <option value="Not really">Not really</option>
        //             <option value="Nice to have">Nice to have</option>
        //             <option value="Somewhat">Somewhat</option>
        //             <option value="Sure">Somewhat</option>
        //             <option value="Totally">Totally</option>
        //           </select>
        //         </div>
        //       </div>';
        //   }
      ?>
      <table class="table table-bordered">
        <tbody>
      <?php
        $names = ['ideas', 'learning', 'collaboration', 'environment', 'support', 'opportunities', 'connecting', 'impact', 'events', 'booking'];
        foreach ($names as $name)
          {      
              echo '<tr>
                    <td><label for="'.$name.'">'.$name.'</label></td>
                      <td><label><input type="radio" value="Not really" name="'.$name.'">Not really</label></td>
                      <td><label><input type="radio" value="Nice to have" name="'.$name.'">Nice to have</label></td>
                      <td><label><input type="radio" value="Somewhat" name="'.$name.'">Somewhat</label></td>
                      <td><label><input type="radio" value="Sure" name="'.$name.'">Sure</label></td>
                      <td><label><input type="radio" value="Totally" name="'.$name.'">Totally</label></td>
                  <tr>';    
          }

        ?>
        </tbody>
        </table>
      <div class="form-group"> 
        <div class="col-sm-offset-2 col-sm-4">
          <button type="submit" class="btn btn-default">Submit</button>
        </div>
      </div>        
    </form>

  </div>

</body>

</html>