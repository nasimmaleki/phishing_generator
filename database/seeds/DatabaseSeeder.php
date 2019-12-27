<?php

use Illuminate\Database\Seeder;

use App\Email as Email;
use App\AttackType as AttackType;
use App\Company as Company;
use App\CompanyType as CompanyType;
use App\Topic as Topic;
use Maatwebsite\Excel\Facades\Excel;

use App\Apology;
use App\Subject;
use App\Linkindicator;
use App\Solution;
use App\Note;
use App\Greeting;
use App\Problem;
use App\Signature;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);

        //Creating attack type nodes
        $attack_types=['drivebydownload','attachment','link','dataentry','reply'];
        foreach ($attack_types as $at)
            AttackType::create(['attack_type'=>$at]);

        //Creating Company type nodes
        $company_types=array('banking'=>['PayPal','VISA','Royal Bank Of Canada'],'webmail'=>['Gmail','Yahoo Mail'],'cloudstorage'=>['Google Drive','DropBox'],
                             'ecommerce'=>['Amazon','Ebay','Verizon','Apple'],'shipping'=>['FedEx','UPS','DHL'],
                             'socialmedia'=>['Facebook','Tweeter','LinkedIn'],'greetingcard'=>['Hallmark','123greeting','Mycardmaker'],'insurance'=>['Bluecross'],'taxreturn'=>['Canada'],
                             'travel'=>['Air Canada'],'spearphishing'=>['personal', 'UNB']);//'healthcare'=>[],'contestwinner'=>[],'onlinedating'=>[]
        $topic_types=array( 'PayPal'=>['limiting_account_access',
                                        'being_paid',
                                        'unusual_activity',
                                        'email_verification',
                                        'account_verification'],
                            'Gmail'=>['account_verification',
                                      'email_verification',
                                      'problem with updating account',
                                       'blocked_account',
                                       'award',
                                       'limiting_account_access'
                                      ],
                            'DropBox'=>['account_update',
                                        'email_verification',
                                        'file_sharing',
                                        'credential_verification'],
                            'Amazon'=>['reward',
                                        'limiting_account_access',
                                        'account_verification',
                                        'shipping_information',
                                        'refund_notification',
                                        'canceled_order'],
                            'UPS'=>['notification_of_found_parcel',
                                    'payment_invoice',
                                    'notification_of_failure_sending_parcel',
                                    'notification_of_parcel_tracking',
                                    'notification_of_pending_parcel',
                                    ],
                            'Facebook'=>['account_update',
                                         'pending_notification',
                                        'message_notification',
                                        'like_notification',
                                        'friendrequest_notification',
                                        'deactivated_account',
                                        'credit',
                                        'locked_account',
                                        'account_verification',
                                        'credential_verification'],
                            'Hallmark'=>['receiving_greeting_card'],
                            'Mycardmaker'=>['receiving_greeting_card'],
                            '123greeting'=>['receiving_greeting_card'],
                            'Bluecross'=>['security_notice'],
                            'Canada'=>['tax_return'],
                            'Air Canada'=>['receipt'],
                            'Apple'=>['account_update'],
                            );
        foreach ($company_types as $ct=>$companies){
            $company_type=CompanyType::create(['company_type' => $ct]);
            foreach ($companies as $company) {
                $c=Company::createWith(['company_name'=>$company],['companytype'=>$company_type]);
                if(array_key_exists($company,$topic_types))
                     foreach ($topic_types[$company] as $topic){
                         $t=Topic::where('topic','=',$topic)->get();
                         if(!$t->count())
                             Topic::createWith(['topic'=>$topic],['company'=>$c]);
                         else
                             $c->topics()->save($t[0]);
                }
            }
        }
////////////
        $rows=Excel::load('phishingemails.xls', function($reader){})->get();
        foreach ($rows as $key=>$r){
            $email=Email::create();

            $company_type=CompanyType::where('company_type','=',$r->company_type)->first();
            $company=Company::where('company_name','=',$r->companies)->first();
            if($company==null)
            {
                $company=Company::create(['company_name'=>$r->companies]);
                $company_type->company()->save($company);
            }

            $company->emails()->save($email);


            $topic=Topic::where('topic','=',$r->topic)->first();
            if($topic==null)
                Topic::createWith(['topic'=>$r->topic],['company'=>$company]);
            elseif($company->topics()->where('topic','=',$r->topic)->first()==null)
                $company->topics()->save($topic);

            Topic::where('topic','=',$r->topic)->first()->emails()->save($email);


            $attack_type=AttackType::where('attack_type','=',$r->attacktype)->first();
            $attack_type->emails()->save($email);

            if($r->subject!='') {
                $subject = Subject::where('subject','=',$r->subject)->get();
                if(!$subject->count())
                    Subject::createWith(array('subject' => $r->subject,'usage'=>0),['email'=>$email]);
                else
                    $subject[0]->email()->save($email);
            }
            if($r->solution!=''){
                $solution = Solution::where('solution','=',$r->solution)->get();
                if(!$solution->count())
                    Solution::createWith(array('solution' => $r->solution,'usage'=>0),['email'=>$email]);
                else
                    $solution[0]->email()->save($email);
            }
            if($r->problem!=''){
                $problem = Problem::where('problem','=',$r->problem)->get();
                if(!$problem->count())
                    Problem::createWith(array('problem'=>$r->problem,'usage'=>0),['email'=>$email]);
                else
                    $problem[0]->email()->save($email);
            }
            if($r->note!=''){

                $note = Note::where('note','=',$r->note)->get();
                if(!$note->count())
                    Note::createWith(array('note'=>$r->note,'usage'=>0),['email'=>$email]);
                else
                    $note[0]->email()->save($email);
            }
            if($r->greeting!=''){
                $greeting = Greeting::where('greeting','=',$r->greeting)->get();
                if(!$greeting->count())
                    Greeting::createWith(array('greeting'=>$r->greeting,'usage'=>0),['email'=>$email]);
                else
                    $greeting[0]->email()->save($email);
            }
            if($r->signature!=''){
                $signature = Signature::where('signature','=',$r->signature)->get();
                if(!$signature->count())
                    Signature::createWith(array('signature'=>$r->signature,'usage'=>0),['email'=>$email]);
                else
                    $signature[0]->email()->save($email);
            }
            if($r->apology!=''){
                $apology = Apology::where('apology','=',$r->apology)->get();
                if(!$apology->count())
                    Apology::createWith(array('apology'=>$r->apology,'usage'=>0),['email'=>$email]);
                else
                    $apology[0]->email()->save($email);
            }
            if($r->link_indicator!=''){
                $indicator = Linkindicator::where('linkindicator','=',$r->link_indicator)->get();
                if(!$indicator->count())
                    Linkindicator::createWith(array('linkindicator'=>$r->link_indicator,'usage'=>0),['email'=>$email]);
                else
                    $indicator[0]->email()->save($email);
            }
        }
    }
}
