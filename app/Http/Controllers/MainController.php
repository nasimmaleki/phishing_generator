<?php

namespace App\Http\Controllers;

use App\Email;
use App\Subject;
use App\Topic;
use App\Solution;
use App\Problem;
use App\Signature;
use App\Greeting;
use App\Note;
use App\Apology;
use App\Linkindicator;
use App\AttackType;
use Faker\Provider\DateTime;
use Illuminate\Support\Facades\Input;
use App\Company;
use App\CompanyType;

use Maatwebsite\Excel\Collections\SheetCollection;
use Maatwebsite\Excel\Facades\Excel;
use \TSF\Neo4jClient\Facades\Neo4jClient;
use Illuminate\Http\Request;

class MainController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    const weight_company = 4;
    const weight_company_type=2;

    public function getIndex()
    {
        $route='/insertstore';
        $company_types = CompanyType::all('company_type');
        $types=[];
        foreach ($company_types as $c){
            if(array_search($c['company_type'],$types)==false)
                array_push($types,$c['company_type']);
        }
        $attack_types=array('dataentry'=>'dataentry','reply'=>'reply','drivebydownload'=>'Drive by download','attachment'=>'Attachment','link'=>'Link');

        $organ_types=array_combine($types,$types);
        $companies=array();
        $topics=array();

        return view('dashboard.email.create',compact('route','attack_types','organ_types','companies','topics'));
    }

    public function getForm()
    {
        $input = Input::get('mail');
//      $date = new DateTime();
        Excel::load('openedlink.xls', function ($reader) use ($input) {
            $reader->sheet('Sheet1', function ($sheet) use ($input) {

                $sheet->prependRow(array(
                    strval($input),
                    strval( date("F, j, Y, g:i a"))
                ));
            });

        })->store('xls', public_path('/'), false);
        $route='/formstore';

        return view('welcome',compact('route'));
    }
    #This if for second day urec
    public function getFormm()
    {
        $input = Input::get('mail');
//      $date = new DateTime();
        Excel::load('openedlink2.xls', function ($reader) use ($input) {
            $reader->sheet('Sheet1', function ($sheet) use ($input) {

                $sheet->prependRow(array(
                    strval($input),
                    strval( date("F, j, Y, g:i a"))
                ));
            });

        })->store('xls', public_path('/'), false);
        $route='/formstoree';

        return view('welcome2',compact('route'));
    }

    public function getTrack()
    {
        $input = Input::get('mail');
//        $date = new DateTime();
        Excel::load('openedmail.xls', function ($reader) use ($input) {
            $reader->sheet('Sheet1', function ($sheet) use ($input) {

                $sheet->prependRow(array(
                    strval($input),
                    strval( date("F, j, Y, g:i a"))
                ));
            });

        })->store('xls', public_path('/'), false);

        return "#";
    }
    public function getThanks()
    {
        return view('thanks');
    }
    public  function postForm(Request $request)
    {
        $input = $request->only(['email','recognition', 'explanation', 'hints','attachment','content','lures']);

        Excel::load('survey.xls', function ($reader) use ($input) {
            $reader->sheet('Sheet1', function ($sheet) use ($input) {

                $sheet->prependRow(array(
                    strval($input['email']),
                    strval($input['recognition']),
                    strval($input['attachment']),
                    strval($input['content']),
                    strval($input['hints']),
                    strval($input['lures']),
                    strval($input['explanation'])
                ));
            });

        })->store('xls', public_path('/'), false);
        return redirect(url('/thanks'));
    }
    #This if for second day urec
    public  function postFormm(Request $request)
    {
        $input = $request->only(['email','recognition', 'explanation', 'hints','content','lures']);

        Excel::load('survey2.xls', function ($reader) use ($input) {
            $reader->sheet('Sheet1', function ($sheet) use ($input) {

                $sheet->prependRow(array(
                    strval($input['email']),
                    strval($input['recognition']),
                    strval($input['content']),
                    strval($input['hints']),
                    strval($input['lures']),
                    strval($input['explanation'])
                ));
            });
        })->store('xls', public_path('/'), false);
        return redirect(url('/thanks'));
    }
    public function getInsert()
    {
        $route='/insertstore';
        $company_types = CompanyType::all('company_type');
        $types=[];
        foreach ($company_types as $c){
            if(array_search($c['company_type'],$types)==false)
                array_push($types,$c['company_type']);
        }
        $attack_types=array('dataentry'=>'dataentry','reply'=>'reply','drivebydownload'=>'drivebydownload','attachment'=>'attachment','link'=>'link');

        $organ_types=array_combine($types,$types);
        $companies=array();
        $topics=array();

        return view('dashboard.insert.create',compact('route','attack_types','organ_types','companies','topics'));
    }
    public function getCompany(Request $request){
       $type=Input::get('type');
       $temp=CompanyType::where('company_type','=',$type)->first()->company()->get();
       $companies=[];

       foreach($temp as $t){
            array_push($companies,$t->company_name);
       }

       $companies=array_combine($companies,$companies);
       return $companies;
    }
    public function getCname(Request $request){

        $c=trim(Input::get('query'));

        $temp=Company::where('company_name','=~','.*'.$c.'.*')->get();
        $companies=[];

        foreach($temp as $t){
            array_push($companies,$t->company_name);
        }
        return $companies;
    }
    public function getTopic(Request $request){
        $company=Input::get('company');
        $temp=Company::where('company_name','=',$company)->first()->topics()->get();
        $topics=[];

        foreach($temp as $t){
            array_push($topics,$t->topic);
        }
        $topics=array_combine($topics,$topics);
        return $topics;
    }
    public function getTname(Request $request){
        $topic=Input::get('query');
        $temp=Topic::where('topic','=~','.*'.$topic.'.*')->get();

        $topics=[];
        foreach($temp as $t){
            array_push($topics,$t->topic);
        }

        return $topics;
    }

    public function getGenerate(){
        $href="http://205.174.165.75:4050/index?email=";
        $at=Input::get('type');
        $c=Input::get('company');
        $company=Company::where('company_name','=',$c)->first();
        $company_type=Neo4jClient::run('match (c:Company{company_name:"'.$c.'"})<-[:COMPANYTYPE]-(t:CompanyType) return t.company_type as company_type')->getRecord();
        $topic=Input::get('topic');
//        dd($company_type->get('company_type'));
        ###############Greeting  Generation
        #chooses the email with the highest score
        $result=Neo4jClient::run('match (g:Greeting)-[:HASGREETING]->(e:Email)<-[:HASCOMPANY]-(c:Company)
                                  where c.company_name="'.$c.'" 
                                  with g as greeting,ID(g) as id,5*count(e) as count order by count  desc 
                                  return greeting,id ,count limit 1  union 
                                  match (g1:Greeting)-[:HASGREETING]->(e1:Email)<-[:HASCOMPANY]
                                  -(c1:Company)<-[:COMPANYTYPE]-(ct:CompanyType)
                                  where ct.company_type="'.$company_type->get('company_type').'" and c1.company_name <> "'.$c.'"  
                                  with g1 as greeting,ID(g1) as id, 2*count(e1) as count 
                                  order by count desc return greeting,id, count limit 1')->getRecords();

        $temp="";
        $greeting="";

        foreach ($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $greeting=$r->get('greeting');
                $id=$r->get('id');
            }
        }

        Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');
        #################signature Generating
        $result=Neo4jClient::run('match (s:Signature)-[:HASSIGNATURE]->(e:Email)<-[:HASCOMPANY]-(c:Company) 
                                    where c.company_name="'.$c.'"
                                    with s as signature,ID(s) as id,5*count(e) as count
                                    order by count  desc return signature,id,count limit 1 
                                    union
                                    match (s1:Signature)-[:HASSIGNATURE]->(e1:Email)<-[:HASCOMPANY]-(c1:Company)<-[:COMPANYTYPE]-(ct:CompanyType) 
                                    where ct.company_type="'.$company_type->get('company_type').'" and c1.company_name <> "'.$c.'"  
                                    with s1 as signature,ID(s1) as id ,2*count(e1) as count 
                                    order by count desc return signature, id ,count limit 1')->getRecords();
        $temp=0;
        $signature="";
        foreach ($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $signature=$r->get('signature');
                $id=$r->get('id');
            }
        }
        Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');
        ##################Subject Generating
        $result=Neo4jClient::run('match (t:Topic{topic:"'.$topic.'"})-[:HASTOPIC]->(e:Email)<-[:HASSUBJECT]-(s:Subject),
        (e)<-[:HASCOMPANY]-(c:Company{company_name:"'.$c.'"}) with 9*count(e) as count,s as subject, ID(s) as id
         order by count desc return count,id ,subject limit 1  
         union				                                        
         match  (t)-[:HASTOPIC]->(e1:Email)<-[:HASSUBJECT]-(s1:Subject),
         (e1)<-[:HASCOMPANY]-(c1:Company)<-[:COMPANYTYPE]-(ct1:CompanyType{company_type:"'.$company_type->get('company_type').'"}) 
         where c1.company_name<>"'.$c.'" with 6*count(e1) as count,s1 as subject,ID(s1) as id
          order by count desc return count,id, subject limit 1	
          union				                               
          match  (t)-[:HASTOPIC]->(e2:Email)<-[:HASSUBJECT]-(s2:Subject),(e2)<-[:HASCOMPANY]-(c2:Company)<-[:COMPANYTYPE]-(ct2:CompanyType)
           where c2.company_name<>"'.$c.'" and ct2.company_type<>"'.$company_type->get('company_type').'"
           with 4*count(e2) as count,s2 as subject, ID(s2) as id order by count desc return count,id, subject limit 1')->getRecords();
        $temp=0;
        $subject="";
        foreach($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $subject=$r->get('subject');
                $id=$r->get('id');
            }
        }

        Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');

        ##############Problem Generating
        $reshte='match (t:Topic{topic:"'.$topic.'"})-[:HASTOPIC]->(e:Email)<-[:HASPROBLEM]-(p:Problem),
        (e)<-[:HASCOMPANY]-(c:Company{company_name:"'.$c.'"}) with 9*count(e) as count,p as problem,ID(p) as id 
        order by count return count, problem,id limit 1
        union	
        match  (t)-[:HASTOPIC]->(e1:Email)<-[:HASPROBLEM]-(p1:Problem),
        (e1)<-[:HASCOMPANY]-(c1:Company)<-[:COMPANYTYPE]-(ct1:CompanyType{company_type:"'.$company_type->get('company_type').'"})
        where c1.company_name<>"'.$c.'" 
        with 6*count(e1) as count,p1 as problem,ID(p1) as id
        order by count return count, problem, id limit 1
        union
        match  (t)-[:HASTOPIC]->(e2:Email)<-[:HASPROBLEM]-(p2:Problem),
        (e2)<-[:HASCOMPANY]-(c2:Company)<-[:COMPANYTYPE]-(ct2:CompanyType) 
        where c2.company_name<>"'.$c.'" and ct2.company_type<>"'.$company_type->get('company_type').'
        " with 4*count(e2) as count,p2 as problem,ID(p2) as id
        order by count return count, problem,id limit 1';

        $result=Neo4jClient::run($reshte)->getRecords();

        $temp=0;
        $problem="";
        foreach($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $problem=$r->get('problem');
                $id=$r->get('id');
            }
        }
       Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');
        ###############Solution Generating
        $result=Neo4jClient::run('match (t:Topic{topic:"'.$topic.'"})-[:HASTOPIC]->(e:Email)<-[:HASSOLUTION]-(s:Solution),
        (e)<-[:HASCOMPANY]-(c:Company{company_name:"'.$c.'"}) 
         with 9*count(e) as count,s as solution,ID(s) as id 
         order by count return count ,solution,id limit 1
         union
         match  (t)-[:HASTOPIC]->(e1:Email)<-[:HASSOLUTION]-(s1:Solution),
         (e1)<-[:HASCOMPANY]-(c1:Company)<-[:COMPANYTYPE]-(ct1:CompanyType{company_type:"'.$company_type->get('company_type').'"})
         where c1.company_name<>"'.$c.'" 
         with 6*count(e1) as count,s1 as solution ,ID(s1) as id
         order by count return count, solution,id limit 1
         union				                             
         match  (t)-[:HASTOPIC]->(e2:Email)<-[:HASSOLUTION]-(s2:Solution),
         (e2)<-[:HASCOMPANY]-(c2:Company)<-[:COMPANYTYPE]-(ct2:CompanyType)
         where c2.company_name<>"'.$c.'" and ct2.company_type<>"'.$company_type->get('company_type').'"
         with 4*count(e2) as count,s2 as solution,ID(s2) as id 
         order by count return count, solution,id limit 1')->getRecords();
        $temp=0;
        $solution="";
        foreach($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $solution=$r->get('solution');
                $id=$r->get('id');
            }
        }
        Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');
        ############## link indicator

        $reshte='match (a:Attack_Type{attack_type:"'.$at.'"})-[:HASATTACKTYPE]->(e:Email)<-[:HASLINKINDICATOR]-(l:Linkindicator),
        (e)<-[:HASCOMPANY]-(:Company{company_name:"'.$c.'"}) with 9*count(e) as count,l as link,ID(l) as id order by count desc 
        return count, link,id limit 1   union				                                                       
        match  (a)-[:HASATTACKTYPE]->(e1:Email)<-[:HASLINKINDICATOR]-(l1:Linkindicator),(e1)<-[:HASCOMPANY]-(c1:Company)<-[:COMPANYTYPE]-(ct1:CompanyType{company_type:"'.$company_type->get('company_type').'"}) 
        where c1.company_name<>"'.$c.'" with 6*count(e1) as count,l1 as link,ID(l1) as id 
        order by count desc  return count, link,id limit 1
        union
        match  (a)-[:HASATTACKTYPE]->(e2:Email)<-[:HASLINKINDICATOR]-(l2:Linkindicator),
        (e2)<-[:HASCOMPANY]-(c2:Company)<-[:COMPANYTYPE]-(ct2:CompanyType) 
        where c2.company_name<>"'.$c.'" and ct2.company_type<>"'.$company_type->get('company_type').'" with 4*count(e2) as count,l2 as link,ID(l2) as id 
        order by count desc return count, link,id limit 1';
        $result=Neo4jClient::run($reshte)->getRecords();

        $temp=0;
        $link='';
        foreach($result as $r){
            if($r->get('count')>$temp) {
                $temp = $r->get('count');
                $link=$r->get('link');
                $id=$r->get('id');
            }
        }

        if($link=='' and $at=='link') $link="Please Click Here!";
        if($link=='' and $at=='dataentry') $link="Please enter the data";
        if($link=='' and $at=='reply') $link="Please reply this email.";
        if($link=='' and $at=='drivebydownload') $link="Please Click Here!";
        if($link=='' and $at=='attachment') $link="Please download the attachment.";
//      dd($link,$at);
        Neo4jClient::run('match (n) where ID(n)='.$id.' set n.usage=n.usage+1');
//        dd(["greeting"=>$greeting->greeting,
//            "signature"=>$signature->signature,
//            "problem"=>$problem->problem,
//            "solution"=>$solution->solution,
//            "link"=>$link->linkindicator
//        ]);

       $res=view('dashboard.email.companies.'.$c,["subject"=>$subject!=""?$subject->subject:null,
           "phishing_url"=>'#',"greeting"=>($greeting!=""?$greeting->greeting:null),
           "signature"=>$signature!=""?$signature->signature:null,
           "link"=>$link!=""?$link->linkindicator:null,"problem"=>$problem!=""?$problem->problem:null,
           "solution"=>$solution!=""?$solution->solution:null,"href"=>$href])->render();
      return array('res'=>$res,'subject'=>$subject->subject);
    }
    public function store()
    {
    }
    public  function postInsert(Request $request){
//        dd($request);
        $input = $request->only(['id','attack_type','organisation_type','company',
                                'topic','subjectt','greeting',
                                'apology','problem','solution',
                                'linkindicator','note','signature',]);

        Excel::load('emails.xls', function($reader) use ($input)
        {
            $reader->sheet('Sheet1',function($sheet)  use ($input) {
                $sheet->prependRow(array(strval($input['id']),
                                         strval($input['organisation_type']),
                                         strval($input['company'][0]),strval($input['topic'][0]),
                                         strval($input['attack_type']),
                                         strval($input['subjectt']),strval($input['greeting']),strval($input['apology']),
                                         strval($input['problem']),strval($input['solution']),strval($input['linkindicator']),
                                         strval($input['note']),strval($input['signature'])));
            });

        })->store('xls', public_path('/'), false);


        $email=Email::create();

        $attack_type=AttackType::where('attack_type','=',$input['attack_type'])->first();
        $attack_type->emails()->save($email);

        $org_type=CompanyType::where('company_type','=',$input['organisation_type'])->first();

        $topic=Topic::where('topic','=',$input['topic'][0])->first();

        if(!isset($topic)){
            $topic=Topic::create(['topic'=>$input['topic'][0]]);
            $company=Company::where('company_name','=',$input['company'][0])->first();
            if(isset($company)){
                $company->topics()->save($topic);
            }
        }
        $topic->emails()->save($email);

        $company=Company::where('company_name','=',$input['company'][0])->first();
        if(!isset($company))
        {
            $company=Company::create(['company_name'=>$input['company'][0]]);
            $org_type->company()->save($company);
            $company->topics()->save($topic);
        }
        $company->emails()->save($email);


        $subject=Subject::where('subject','=',$input['subjectt'])->first();
        if(!isset($subject))$subject=Subject::create(['subject'=>$input['subjectt'],'usage'=>0]);
        $subject->email()->save($email);

        $greeting=Greeting::where('greeting','=',$input['greeting'])->first();
        if(!isset($greeting))$greeting=Greeting::create(['greeting'=>$input['greeting'],'usage'=>0]);
        $greeting->email()->save($email);

        $apology=Apology::where('apology','=',$input['apology'])->first();
        if(!isset($apology))$apology=Apology::create(['apology'=>$input['apology'],'usage'=>0]);
        $apology->email()->save($email);

        $problem=Problem::where('problem','=',$input['problem'])->first();
        if(!isset($problem))$problem=Problem::create(['problem'=>$input['problem'],'usage'=>0]);
        $problem->email()->save($email);

        $solution=Solution::where('solution','=',$input['solution'])->first();
        if(!isset($solution))$solution=Solution::create(['solution'=>$input['solution'],'usage'=>0]);
        $solution->email()->save($email);

        $link=Linkindicator::where('linkindicator','=',$input['linkindicator'])->first();
        if(!isset($link))$link=Linkindicator::create(['linkindicator'=>$input['linkindicator'],'usage'=>0]);
        $link->email()->save($email);

        $note=Note::where('note','=',$input['note'])->first();
        if(!isset($note))$note=Note::create(['note'=>$input['note'],'usage'=>0]);
        $note->email()->save($email);

        $signature=Signature::where('signature','=',$input['signature'])->first();
        if(!isset($signature))$signature=Signature::create(['signature'=>$input['signature'],'usage'=>0]);
        $signature->email()->save($email);

        return redirect(url('/insert'));
    }
}
