<?php
// Content seed for the existing Help & Training category. No application boot or writes.
return array(
    array(
        'slug' => 'exam-result-workflow',
        'title' => '00. Exam Training: Yahan Se Shuru Karein',
        'summary' => 'Pehle kya kholna hai? Setup se marks, final result, A4 marksheet aur A3 Patrak tak poora order. Naye operator aur teacher ke liye start guide.',
        'screen_paths' => 'admin/examgroup,admin/examgroup/*,admin/examworkspace/*,admin/examresult,report/examinations',
        'keywords' => 'exam training start help process pehle kya kare workflow examination cbse mp new operator teacher',
        'content' => <<<'HTML'
<div class="help-note"><strong>Ye guide kis ke liye hai?</strong> Exam incharge, class teacher aur report print karne wale staff ke liye. Pehli baar setup kar rahe hain to neeche diye order me chalein. Setup ho chuka hai to apne kaam wala guide kholein.</div>
<h3>Sabse pehle ye 4 cheezein dekhein</h3>
<ol><li>School ka naam aur <strong>Current Session</strong> sahi ho. Dusre saal ka data dekhna hai to usi session ko select karein.</li><li>Har exam screen par <strong>Session, Exam Group, Class, Section</strong> dobara dekhein. Marks/grade entry par <strong>Exam</strong> bhi select hota hai.</li><li>School ki approved subject list, maximum/minimum marks aur weightage sheet paas rakhein. Guide ke example ko school ki policy samajhkar copy na karein.</li><li>Sirf dekhne ki permission se save nahi hota. Button nahi dikhe to school Super Admin se us kaam ki permission check karayein.</li></ol>
<h3>Pehli baar setup ka sahi order</h3>
<ol><li><strong>Academics &gt; Subjects / Subject Group:</strong> existing subjects aur session ki class-section mapping check karein.</li><li><strong>Examinations &gt; Exam Group:</strong> group kholein, required exams banayein, session aur Display Order set karein.</li><li><strong>Exam ki Add Subjects window:</strong> har exam, class aur section ke subjects, date/time aur marks limits save karein.</li><li><strong>CCE Setup:</strong> class groups, total 100% weightage aur exam-to-component mapping save karein.</li><li><strong>School Report Header:</strong> session ki school details aur class group ke report templates save karein.</li><li><strong>Student Marks Entry / Student Grade Entry:</strong> numeric marks aur grade-only activities alag screens par bharein.</li><li><strong>Generate Result:</strong> final calculation ke liye complete students ke results generate karein; skipped list padhein.</li><li><strong>Class Result Summary:</strong> generated count, Pass/Supplementary/Fail check karein.</li><li><strong>Print Marksheet:</strong> A4 Portrait me student report check karein. <strong>Class Patrak:</strong> A3 Landscape me class register check karein.</li></ol>
<h3>Aapko abhi kaunsa kaam karna hai?</h3>
<ul><li><strong>Sirf marks dalne hain:</strong> guide 06 se shuru karein. Dobara Exam Group/Subjects banane ki zaroorat nahi.</li><li><strong>Sirf ek exam ke marks ki report chahiye:</strong> Save Marks ke baad Print Marksheet kholein. Interim report ke liye final Generate Result zaroori nahi.</li><li><strong>Poore saal ka final result chahiye:</strong> configured numeric exams ki required entries complete karke Generate Result karein.</li><li><strong>Timetable/admit card chahiye:</strong> guide 13 padhein. Ye marks enter karne se pehle bhi kiya ja sakta hai.</li><li><strong>Error aa raha hai:</strong> guide 15 me message se solution dhoondhein. Guess karke record delete na karein.</li></ul>
<h3>Teen alag kaam, teen alag matlab</h3>
<p><strong>Save Marks</strong> entry ko store karta hai. <strong>Generate Result</strong> saved entries se final calculation banata hai. <strong>Print / PDF</strong> jo report load hui hai use print karta hai; ye marks save ya result recalculate nahi karta.</p>
<h3>Training kaise complete karein?</h3>
<ol><li>Neeche guide list se relevant topic kholein; har guide me pehle taiyari, steps aur check diya hai.</li><li>Real marks me trial numbers na bharein. Approved entries par hi kaam karein; demo ke liye school se alag test environment lein.</li><li>Process samajhne ke baad upar <strong>Mark as complete</strong> karein. Ye sirf aapki training progress hai, exam publish nahi hota.</li><li>Page ke question-mark help button se us screen ki guides milengi. Help &amp; Training search me <strong>marks save</strong>, <strong>grade only</strong>, <strong>CCE</strong> ya <strong>A3</strong> likh sakte hain.</li></ol>
HTML
    ),
    array(
        'slug' => 'exam-session-subject-mapping',
        'title' => '01. Session, Subjects Aur Class Mapping',
        'summary' => 'Sahi session me existing subjects reuse karein; Core, Additional aur Elective ka fark samjhein. Subject Group se class-section ke subjects ready karein.',
        'screen_paths' => 'admin/subject,admin/subject/*,admin/subjectgroup,admin/subjectgroup/*,admin/examgroup/addexam/*',
        'keywords' => 'session subjects subject group mapping class section core additional elective duplicate subject missing new session',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Class-section me students enrolled aur active hone chahiye. School ki approved subject list aur har subject ki result category confirm karein. <strong>Subjects master common hai; subject ko har exam ya har naye session ke liye dobara na banayein.</strong></p>
<h3>Subjects master check karne ke steps</h3>
<ol><li><strong>Academics &gt; Subjects</strong> kholein. Subject name/code ko existing list me dhoondhein.</li><li>Subject mil gaya to wahi reuse karein. Sirf genuinely naya subject ho tab name, type, code aur Result Category bhar kar Save karein.</li><li><strong>Core:</strong> final total, percentage aur Pass/Supplementary/Fail me count hone wala numeric subject.</li><li><strong>Additional:</strong> numeric subject ho sakta hai, lekin final Core total me include nahi hota. Iski configured entries ko adhura chhodne se generation me student skip ho sakta hai.</li><li><strong>Elective:</strong> current workflow me grade entry ke liye use hota hai. Sirf optional numeric subject samajhkar Elective select na karein; numeric optional subject ke liye approved Additional setup check karein.</li><li>Master category/name badalne se us subject ko use karne wale dusre classes/sessions ke reports par asar ho sakta hai. Routine marks correction ke liye master category na badlein.</li></ol>
<h3>Session-wise Subject Group banane/check karne ke steps</h3>
<ol><li>Upar <strong>Current Session</strong> check karein. Subject Group naya save hote waqt isi current session ka use karta hai; yahan alag exam filter samajhkar kaam na karein.</li><li><strong>Academics &gt; Subject Group</strong> kholein. Pehle existing group dekhein.</li><li>Group name, Class, required Sections aur Subjects select karein. Description zaroorat ho to bharein.</li><li>Existing group sahi hai to reuse karein; missing mapping ko approved list ke mutabik edit karein. Same class-section ka duplicate setup banane se bachein.</li><li>Save ke baad group dobara kholkar class, sections aur selected subjects verify karein.</li><li>Ab <strong>Exam Group &gt; exam ki Add Subjects window</strong> me wahi Class/Section select karke <strong>Load Subjects</strong> karein.</li></ol>
<h3>Check: kaam sahi hua?</h3>
<p>Example: Class I, Section A ke liye Hindi, English, Maths, EVS expected hain to wahi list load honi chahiye. Dusri class ke subjects aayein to mapping/session check karein, marks entry shuru na karein.</p>
<h3>Subject ya student nahi dikh raha?</h3>
<ol><li>School, Current Session aur exam ka Session match karein.</li><li>Subject Group me class aur exact section select hai ya nahi dekhein.</li><li>Student ki us session me class-section enrollment aur active status school admin se check karayein. Missing student ko duplicate admission dekar add na karein.</li><li>Mapping sahi hone ke baad Add Subjects me Load Subjects dobara karein; phir subject configuration Save karein.</li></ol>
<div class="help-warning">Naye session me purane saal ki marks entry edit karke reuse na karein. Same subject IDs reuse honge, lekin class mappings, exam setup, CCE weights aur report header naye session me verify karne honge.</div>
HTML
    ),
    array(
        'slug' => 'exam-group-exam-setup',
        'title' => '02. Exam Group Aur Exams Ka Setup',
        'summary' => 'Group, New Exam, Session, Display Order aur Publish options ka sahi use. Exam banana aur usme subjects save karna alag steps hain.',
        'screen_paths' => 'admin/examgroup,admin/examgroup/index,admin/examgroup/addexam/*,admin/examgroup/edit/*',
        'keywords' => 'exam group monthly half yearly annual project new exam display order publish status link exams subjects included',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>School ka approved exam plan tayyar rakhein: kaunse exams, kis session me, aur kis order me report par aayenge. Existing Exam Group pehle check karein.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; SETUP &gt; Exam Group</strong> kholein.</li><li>Required group pehle se hai to uski exam list kholein. Nahi hai to Name, Exam Type aur optional Description bhar kar Save karein. Exam Type school ki approved grading/reporting scheme ke mutabik select karein.</li><li>Group ki exam list me <strong>New Exam</strong> par click karein.</li><li><strong>Exam:</strong> exact naam bharein, jaise Monthly Exam. Naam report ke exam heading me use hota hai; spelling save se pehle check karein.</li><li><strong>Session:</strong> jis academic year ka exam hai wahi select karein.</li><li><strong>Display Order:</strong> report/list ka order set karein, jaise Monthly = 1, Half Yearly = 2, Annual = 3, Project = 4. Whole number use karein.</li><li><strong>Publish / Publish Result:</strong> school ki release approval ke mutabik set karein. Ye flags hain, Save Marks ya Generate Result ka replacement nahi.</li><li>Save karein. List me exam name, session aur order dobara dekhein.</li><li>Ab us exam ki <strong>Add Subjects</strong> action kholein. Class/section ke subjects configure aur Save karna agla zaroori step hai.</li><li>Har required exam ke liye yahi process karein. Ek exam me subject save karne se baaki exams me automatic copy nahi hota.</li></ol>
<h3>Example aur expected result</h3>
<p>Monthly, Half Yearly, Annual aur Project banaye hain to list me chaar rows dikhengi. <strong>Subjects Included = 0</strong> ka matlab us exam me abhi subject rows save nahi hain. Exam ka naam bana dena marks entry ke liye kaafi nahi.</p>
<h3>Link Exams aur CCE Setup me fark</h3>
<p><strong>Link Exams</strong> purane linked-exam result flow ka option hai. Current class-wise <strong>Generate Result / Class Patrak</strong> ke weightage ke liye <strong>CCE Setup</strong> use karein. Link Exams save karke CCE mapping automatically ready hone ki ummeed na karein.</p>
<h3>Check aur savdhani</h3>
<ul><li>Ek hi naam ka exam galat session me dikh raha ho to correct row pehchanein; bina check kiye duplicate New Exam na banayein.</li><li>Exam delete karne se linked setup/records par asar ho sakta hai. Correction ke liye pehle Edit aur approved process use karein.</li><li>Publish Result par tick karne se CCE final result calculate nahi hota. Marks complete, Generate Result aur report checking alag se karni hai.</li><li>Parent/student ko release karne se pehle school incharge authorized account se visibility check kare. Admin ki Print Marksheet preview ko publication ka proof na samjhein.</li></ul>
HTML
    ),
    array(
        'slug' => 'exam-subject-marks-configuration',
        'title' => '03. Add Subjects: Max, Min, Practical Aur Grade Only',
        'summary' => 'Har exam/class/section ka subject setup Save karein. Theory 60, Practical 20 jaise limits, date/time, Grade Only aur save verification ka poora process.',
        'screen_paths' => 'admin/examgroup/addexam/*,admin/examgroup/getexamSubjects,admin/examgroup/addexamsubject',
        'keywords' => 'add subjects save nahi grade only practical theory maximum minimum date time blank duration subjects included 0',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Exam aur session ready hon; Academics ki subject mapping sahi ho. Theory/Practical ki approved maximum aur pass minimum list paas rakhein.</p>
<h3>Subject configuration ke steps</h3>
<ol><li><strong>Exam Group</strong> me required group ki exam list kholein. Correct exam row ki <strong>Add Subjects</strong> action kholein; action pe hover karke naam confirm karein.</li><li>Window ke top par exam/group check karein. <strong>Class</strong> aur <strong>Section</strong> select karke <strong>Load Subjects</strong> karein.</li><li>Existing rows pehle dekhein. Extra required row ke liye <strong>Add Exam Subject</strong> use karein aur existing Subjects master se subject select karein. Same subject duplicate na jodein.</li><li><strong>Date / Time:</strong> blank/new row me current date/time default ho sakta hai. Ye convenience hai, actual timetable nahi. School ke exam ki asli date/time set karein; pehle se saved schedule ko bina wajah na badlein.</li><li><strong>Duration:</strong> scheduled duration bharein. Date, Time aur Duration selected rows ke liye blank nahi chhodne hain. Credit Hours aur Room No school ki zaroorat ke mutabik bharein.</li><li><strong>Theory Max:</strong> numeric subject ke maximum marks, jaise 60. <strong>Theory Min:</strong> passing minimum, jaise school ne 20 approve kiya ho. Min zero ya positive aur Max se kam/barabar ho; Max positive ho.</li><li>Practical hai to <strong>Practical</strong> tick karein. Practical Max aur Practical Min bharein. Example: EVS Theory 40, Theory Min 15, Practical Max 20, Practical Min 8. Ye sirf configuration example hai.</li><li>Sirf letter grade wali activity hai to <strong>Grade Only</strong> tick karein. Isme numeric Max/Min ki jagah grade entry hogi; ise 100 maximum dal kar numeric subject na banayein.</li><li>Saari required rows check karke <strong>Save</strong> karein. Validation aaye to us row ka field correct karein; window close hone ko hi save ka proof na maanein.</li><li>Window dobara kholein, same Class/Section Load Subjects karein aur saved Max/Min, practical aur Grade Only tick verify karein.</li></ol>
<h3>Save nahi ho raha to is order me dekhein</h3>
<ol><li>Class aur Section dono selected hain?</li><li>Har row me valid subject hai, duplicate subject to nahi?</li><li>Date, Time ya Duration blank to nahi? Neeche/right scroll karke sab rows dekhein.</li><li>Numeric Theory Max positive hai? Theory Min usse zyada to nahi?</li><li>Practical tick hai to uske Max/Min bhare hain? Practical nahi hai to tick hataayein.</li><li>Grade-only activity ke liye Grade Only tick Save ke baad bhi present hai?</li></ol>
<div class="help-warning"><strong>Har exam ka setup alag Save hoga.</strong> Monthly me Hindi add hua to Annual/Project me bhi apne aap add nahi hoga. Har required Class/Section combination par repeat karein. Marks aa chuke hon to subject delete ya numeric/grade-only conversion bina incharge approval na karein.</div>
HTML
    ),
    array(
        'slug' => 'exam-cce-weightage-mapping',
        'title' => '04. CCE Setup: 100% Weightage Aur Exam Mapping',
        'summary' => 'Class groups, components aur exams map karein. Raw maximum aur final weight ka fark, worked example aur Generation blocked ka solution.',
        'screen_paths' => 'admin/examworkspace/cce,admin/examworkspace/generate',
        'keywords' => 'cce setup weightage 100 component mapping class group invalid maximum positive not mapped covers only generation blocked',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Is session ke exams aur har required exam ke numeric subject configurations Save hon. School-approved weightage list lein. <strong>Raw maximum</strong> question paper ke marks hain; <strong>weightage</strong> final result me us component ka contribution hai. Dono same hona zaroori nahi.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; CCE Setup</strong> kholein. Sahi <strong>Session</strong> select karein.</li><li><strong>CCE Class Group</strong> me existing group edit karein, ya genuinely naya ho to New Class Group select karein.</li><li><strong>Class Group Name</strong> aur usi policy wali <strong>Classes</strong> select karein. Nursery-8, 9-10 aur 11-12 alag groups ho sakte hain; school ki actual policy follow karein. Ek class ko conflicting groups me na rakhein.</li><li>Har required <strong>CCE Component</strong> ka Weightage (%) bharein. Jo component use nahi hota uska 0 rakhein. Positive weights ka total <strong>exactly 100</strong> ho.</li><li>Component sach me missing ho tab neeche <strong>Add CCE Component</strong> me name, unique code aur order dal kar add karein. Existing component ko dusre spelling se duplicate na banayein.</li><li><strong>Dynamic Exam to CCE Component Mapping</strong> me exam ka group/naam check karke correct component select karein.</li><li>Selected result group ke har configured numeric exam ko map karna hai; mapped component ka weight positive ho. Har Core subject required components me configured ho taaki uska coverage 100% ho.</li><li><strong>Save</strong> karein. Same session/group dobara kholkar selected classes, weights aur exam mappings verify karein.</li></ol>
<h3>Samajhne ke liye example, school policy nahi</h3>
<p>Sirf example: Monthly 10%, Half Yearly 20%, Annual 60%, Project 10% = 100%. Ek subject me 45/60, 48/60, 54/60 aur 16/20 aaye to contribution 7.50 + 16.00 + 54.00 + 8.00 = <strong>85.50 / 100</strong>. Final me raw marks ko seedha jodkar denominator 100 nahi karte.</p>
<p>Ek component me multiple exams mapped hon to unke raw obtained aur maximum pehle combine hote hain, phir us component ka weight apply hota hai. Exam count ke hisab se component ka weight baar-baar add nahi hota.</p>
<h3>Error ka seedha matlab</h3>
<ul><li><strong>Class is not assigned to a CCE class group:</strong> selected session ke group me class select karke Save karein.</li><li><strong>Weightage must total exactly 100:</strong> weights dobara jodein; sirf display ke liye 100 likhna kaafi nahi.</li><li><strong>Exam is not mapped:</strong> exam ko correct component se map karein.</li><li><strong>No positive CCE weightage:</strong> mapped component ka positive approved weight set karein.</li><li><strong>Core subject covers only ...%:</strong> subject kisi required exam/component me configured nahi; guide 03 me setup complete karein.</li><li><strong>Invalid maximum marks:</strong> numeric subject ke actual positive Max correct karein, Grade Only ko numeric na rakhein.</li></ul>
<div class="help-warning">Class-group weights session-wise hain, lekin exam-to-component mapping selected session ke exams par shared hai. Ek group edit karte waqt dusre group ke exam mappings ko bina check badalna/unmap karna sahi nahi. CCE correction ke baad affected class-sections ka final result dobara generate karna hoga.</div>
HTML
    ),
    array(
        'slug' => 'exam-school-header-templates',
        'title' => '05. School Header Aur Report Format Set Karein',
        'summary' => 'Session-wise school name, address, codes, logo aur report templates. A4 Portrait marksheet aur Nursery-8/High/Higher ke A3 Landscape Patrak.',
        'screen_paths' => 'admin/examworkspace/header,admin/marksheet,admin/marksheet/*',
        'keywords' => 'school report header logo address dise code template format design marksheet a4 portrait patrak a3 landscape middle high higher accent',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>School ka approved naam, address, School Code, DISE Code aur logo confirm karein. CCE class groups pehle banayein; templates ki rows unhi groups se aati hain.</p>
<h3>School identity Save karne ke steps</h3>
<ol><li><strong>Examinations &gt; School Report Header</strong> kholein aur target <strong>Session</strong> select karein.</li><li>School Name, School Code, DISE Code, School Level aur Address check/bharein.</li><li>District Name, Block Name, Assembly Name, Jan Shiksha Kendra aur Village/Ward me school ke actual records use karein. Kisi example school ka data na rakhein.</li><li><strong>Academic Session Label</strong> me sahi display year ho. Label badalne se data ka Session nahi badalta; dropdown ka Session bhi sahi hona chahiye.</li><li>Phone aur valid Email bharein. <strong>Logo Asset Path</strong> existing project logo ka local relative path hai, internet URL ya aapke computer ka C:\ path nahi. Existing logo sahi hai to ise na badlein; missing logo ka path admin se lein.</li><li>Is form ka <strong>Save</strong> dabayein aur reload ke baad school details verify karein.</li></ol>
<h3>Class Group Report Templates alag Save honge</h3>
<ol><li>Neeche <strong>Class Group Report Templates</strong> me group aur Classes check karein.</li><li><strong>Patrak Format:</strong> Nursery se 8 ke liye Middle, 9-10 ke liye High School, 11-12 ke liye Higher Secondary wala available preset choose karein.</li><li><strong>Marksheet Format:</strong> dropdown me available approved format choose karein. Current package me School Classic format hai; arbitrary school-design upload/editor is dropdown ka feature nahi hai.</li><li><strong>Accent:</strong> report heading ka approved color choose karein.</li><li>Template section ka apna <strong>Save</strong> karein. Sirf upar school details Save karne se neeche template changes Save nahi hote.</li><li>Print Marksheet aur Class Patrak me same session/class load karke sample report check karein.</li></ol>
<h3>Expected output aur common confusion</h3>
<ul><li>Student marksheet: <strong>A4, Portrait (khada)</strong>.</li><li>Class Patrak ke teeno presets: <strong>A3, Landscape (aada)</strong>.</li><li>Exam names aur subjects entered/configured data se aate hain; heading color/template badalne se marks calculate nahi hote.</li><li><strong>Design Marksheet</strong> purane template flow ka alag screen hai. Usme edit karke current examworkspace Print Marksheet ka layout badalne ki ummeed na karein.</li><li>Templates table blank hai to isi session me CCE Class Group aur classes pehle Save karein.</li></ul>
<div class="help-warning">School header ke sirf display fields correct karne ke liye Generate Result ki zaroorat nahi; report reload karein. School-specific naya layout chahiye to approved sample developer ko dena hoga. Board ka naam/template select karna har board ke result rules ko automatic change nahi karta.</div>
HTML
    ),
    array(
        'slug' => 'exam-student-marks-entry',
        'title' => '06. Student Marks Entry: Partial Save, ABS Aur Limits',
        'summary' => 'Ek student ya ek subject ki entry bhi Save karein. Blank, zero aur ABS ka fark; Theory/Practical limits aur saved marks verify karne ka process.',
        'screen_paths' => 'admin/examworkspace/marks,admin/examgroup/getSubjectByExam,admin/examgroup/entrymarks',
        'keywords' => 'student marks entry save marks partial all record required blank zero absent abs maximum 60 70 theory practical validation',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Approved mark register paas rakhein. Exam ke numeric subjects aur Max/Min guide 03 ke mutabik Saved hon. Is screen par <strong>Grade Only / Elective</strong> activities nahi aati; unke liye Student Grade Entry hai.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; Student Marks Entry</strong> kholein.</li><li><strong>Session, Exam Group, Exam, Class, Section</strong> select karke <strong>Get Subjects</strong> dabayein.</li><li>Student ka naam, Admission/Scholar No aur Roll verify karein. Same naam wale students me sirf naam dekhkar entry na karein.</li><li>Har subject heading me <strong>Theory</strong> aur, jahan applicable ho, <strong>Practical</strong> maximum dekhein.</li><li>Present student ke <strong>Th</strong> box me actual theory marks bharein. Practical subject me <strong>Pr</strong> bhi bharein.</li><li>Exam me absent tha to us student-subject ka status <strong>ABS</strong> select karein. Numeric inputs disable honge. Missing entry ko chupane ke liye ABS na lagayein.</li><li>Jitni valid entries ready hain utni bharein. Baaki student/subject boxes blank chhod sakte hain.</li><li>Neeche <strong>Save Marks</strong> karein. Green success message dekhein.</li><li>Same filters se dobara Get Subjects/reload karein. Saved marks aur ABS register se compare karein; tabhi next exam/class par jaayein.</li></ol>
<h3>Partial Save ka exact rule</h3>
<p><strong>Sab students ke sab marks ek saath bharna zaroori nahi.</strong> Example: 40 students me sirf ek student ke Hindi 45/60 ready hain, to wahi save kar sakte hain. Lekin EVS Theory 40 + Practical 20 hai aur us EVS cell me entry shuru ki hai, to us student ke Theory aur Practical dono chahiye. Sirf Theory bharne par Practical validation aa sakti hai.</p>
<h3>Blank, 0 aur ABS ek jaise nahi</h3>
<ul><li><strong>Blank:</strong> entry abhi nahi hui. Completely blank numeric cell Save ke waqt skip hota hai. Pehle se saved numeric marks ko blank kar dena delete command nahi; purane marks reh sakte hain.</li><li><strong>0:</strong> student present tha aur actual zero marks mile. Zero valid entry hai.</li><li><strong>ABS:</strong> student subject exam me absent tha; attendance/result par asar hota hai.</li><li><strong>Correction:</strong> saved number ko correct number se replace karke Save karein. ABS galat tha to Present choose karke required marks bharein aur Save karein.</li></ul>
<h3>Validation aaye to kya karein?</h3>
<ol><li>Max 60 hai to 70 allowed nahi. Answer-sheet total aur subject configuration dono check karein; validation hatane ke liye Max ko galat na badhayein.</li><li>Negative marks nahi. Decimal entry ho to dot use karein, jaise 45.50; allowed precision do decimal tak hai.</li><li>Practical error ho to correct row ka Pr box check karein; dusre student ki entry correct karne se error nahi hatega.</li><li>Invalid entry par save block ho sakta hai; success message aur reload verification ke bina kisi change ko saved na maanein.</li></ol>
<div class="help-note">Marks Save ke baad interim marksheet load kar sakte hain. Pehle final result generate hua tha aur ab marks correct kiye hain, to final totals/Patrak update karne ke liye same filters par <strong>Generate Result dobara</strong> karein.</div>
HTML
    ),
    array(
        'slug' => 'exam-student-grade-entry',
        'title' => '07. Student Grade Entry: Grade-Only Activities',
        'summary' => 'Grade Only tick se grade nahi milta. A, B, A+ jaise grades Student Grade Entry me save karein; blank grade clear kar sakta hai.',
        'screen_paths' => 'admin/examworkspace/grades,admin/examgroup/addexam/*',
        'keywords' => 'grade only elective student grade entry save grades co scholastic activity art games remark blank grade not saved',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Exam ki Add Subjects window me activity configured ho aur <strong>Grade Only</strong> tick ho, ya master Result Category <strong>Elective</strong> ho. Numeric Hindi/Maths ko sirf is screen par lane ke liye grade-only na karein.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; Student Grade Entry</strong> kholein.</li><li><strong>Session, Exam Group, Exam, Class, Section</strong> select karke <strong>Load Subjects</strong> karein.</li><li>Activity headings aur student ke naam/admission no verify karein.</li><li>Grade box me school ki approved grade value bharein, jaise <strong>A</strong>, <strong>B</strong> ya <strong>A+</strong>. Current field letters, numbers, plus aur minus leta hai, maximum 10 characters. Slash, percentage sign ya poora sentence grade box me na likhein.</li><li>Extra comment dena hai to neeche <strong>Remark</strong> box me likhein; remark optional hai.</li><li>Jinke grades ready hain unke bharein. Baaki blank reh sakte hain; poori class complete karna Save ki condition nahi.</li><li><strong>Save Grades</strong> karein; success ke baad same filters reload karke entered grades aur remarks verify karein.</li><li>Dusre exam ke grades ke liye Exam badal kar Load Subjects karein aur alag Save karein. Grade ek exam se dusre me automatic copy nahi hota.</li></ol>
<h3>Bahut zaroori fark</h3>
<ul><li><strong>Grade Only tick</strong> subject ka mode set karta hai. Ye kisi student ko A/B grade assign nahi karta.</li><li><strong>Numeric marks:</strong> completely blank cell skip hota hai. <strong>Grade form:</strong> pehle se saved grade ko blank karke Save karne se grade clear ho sakta hai. Isliye existing grades ko mass-select karke blank na karein.</li><li><strong>Marks Grade</strong> aur <strong>Student Grade Entry</strong> alag hain: pehla percentage bands ka purana master hai, doosra student ki activity grade entry.</li><li>Co-scholastic output me same activity ke multiple exam grades alag-alag columns ki jagah later ordered available grade se represent ho sakte hain. Report par displayed grade check karein, sab exam grades print hone ka assumption na karein.</li></ul>
<h3>Activity nahi dikh rahi ya marksheet blank hai?</h3>
<ol><li>Same exam, class, section aur session ki Add Subjects window reopen karein.</li><li>Grade Only saved tick / Result Category aur subject presence check karein.</li><li>Phir Student Grade Entry dobara Load Subjects karein.</li><li>Sirf grade-only entries se numeric marksheet ya final Core result ready nahi hota. Student ki numeric marks/ABS entry aur required final result eligibility bhi chahiye.</li></ol>
HTML
    ),
    array(
        'slug' => 'exam-generate-result-scope',
        'title' => '08. Generate Result: Complete Students Aur Safe Regeneration',
        'summary' => 'Ek complete student ka result bhi generate hoga. Incomplete students skip honge; selected Session + Group + Class + Section ke purane calculated results replace honge.',
        'screen_paths' => 'admin/examworkspace/generate,admin/examworkspace/summary',
        'keywords' => 'generate result regenerate replace old delete insert selected filter scope skip incomplete one student result generation blocked',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>CCE groups/weights/mapping, positive numeric maximum aur required entries check karein. Final generation <strong>student-wise complete numeric entry</strong> dekhta hai. Grade-only blanks poori class ko marks entry Save se nahi rokte.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; Generate Result</strong> kholein.</li><li><strong>Session, Exam Group, Class, Section</strong> select karke <strong>Load</strong> karein. Yahan individual Exam selector nahi; selected group ke configured numeric exams calculate honge.</li><li>Chaaron selected filters dobara padhein. Purane published/final report ka approved PDF pehle rakh lein agar correction run kar rahe hain.</li><li><strong>Generate Result</strong> dabayein. Confirmation me selected class ke previous calculated result replacement ka message padhein aur filters sahi hon tab confirm karein.</li><li>Green message me generated students ki count dekhein.</li><li>Yellow <strong>student(s) skipped</strong> line par click karke student-wise reason expand karein. Missing exam/subject/practical entry note karein.</li><li><strong>Class Result Summary</strong> same filters se Load karein; phir marksheet aur Patrak spot-check karein.</li></ol>
<h3>Sirf ek student ki entry ki hai?</h3>
<p>Example: 40 students me ek student ke saare configured numeric subjects/exams complete hain, baaki ke marks nahi bhare. To us ek ka result generate ho sakta hai aur baaki skip honge. Lekin usi ek student ki sirf Hindi entry hui, baaki required numeric subjects/exams incomplete hain, to uska <strong>final result</strong> abhi ready nahi; interim marksheet alag se Print Marksheet me dekh sakte hain.</p>
<h3>Dobara Generate karne par kya replace hota hai?</h3>
<ul><li>Sirf selected <strong>Session + Exam Group + Class + Section</strong> ke calculated result records replace hote hain.</li><li>Usi selection ke eligible complete students ke naye results insert hote hain. Pehle result tha lekin ab student incomplete hai to successful regeneration ke baad uska purana calculated result bhi us selection se hat sakta hai.</li><li>Original entered marks, student admission aur dusre session/class/section ke calculated results is operation ka target nahi hain.</li><li>Common configuration error ya koi bhi eligible student na ho to generation successful replacement nahi karta. Error fix karke retry karein; failed message ko success na samjhein.</li><li>Ye sirf latest-edited student ka refresh nahi hai; selected class-section ke sab eligible students recalculate hote hain.</li></ul>
<h3>Generation blocked aur Skipped me fark</h3>
<p><strong>Generation blocked:</strong> shared setup issue, jaise CCE total/mapping/maximum. Pehle setup correct karein. <strong>Skipped:</strong> particular student ki entry missing, incomplete ya invalid. Un students ke marks correct karke same filters par dobara Generate karein.</p>
<div class="help-warning">Result banwane ke liye missing marks ko 0 ya ABS se na bharein. 0 aur ABS actual academic records hain. Sirf marks entry adhuri hai to use adhura hi rehne dein aur skipped reason ke mutabik baad me complete karein.</div>
HTML
    ),
    array(
        'slug' => 'exam-a4-marksheet-print',
        'title' => '09. Marksheet: Ek Exam, Ek Student Aur A4 Print',
        'summary' => 'Load All / Load Student, interim vs final report aur A4 Portrait print/PDF. Sirf entered exams dikhne aur 60 vs 81.67 formatting ka matlab.',
        'screen_paths' => 'admin/examworkspace/marksheet',
        'keywords' => 'print marksheet a4 portrait khada pdf load all load student one exam interim final result decimal 60 81.67 missing student',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Student ki numeric marks ya genuine ABS entry Save ho. School Report Header sahi ho. Final result columns chahiye to same selection ka final result Generate hua ho.</p>
<h3>Report load karne ke steps</h3>
<ol><li><strong>Examinations &gt; Print Marksheet</strong> kholein.</li><li><strong>Session, Exam Group, Class, Section</strong> select karke <strong>Load All</strong> karein.</li><li>Report ke school name, session, student name, admission no, class/section aur exam headings check karein.</li><li>Sirf ek student ki copy chahiye to Students dropdown se student/admission no select karke <strong>Load Student</strong> karein.</li><li>Dobara poori class load karni ho to filters par <strong>Load All</strong> karein. Print button currently loaded reports print karega.</li><li><strong>Academic Performance</strong> me saved Theory/Practical, co-scholastic grades aur, available ho to, Final Result check karein.</li><li>Correction mile to source entry correct karein; final result pehle generated tha to regenerate karke report reload karein.</li></ol>
<h3>Sirf ek exam entered ho to?</h3>
<p>Student ke sirf Monthly Exam me numeric marks/ABS Save hain to uski marksheet me wahi entered exam aayega. Sirf exam master banane se har unentered exam report me nahi aata. Alag students ki entered exam list alag ho sakti hai.</p>
<p>Final result generate nahi hai to entered marks ka <strong>interim</strong> report mil sakta hai, final calculated columns nahi. Final generate ho chuka ho aur baad me marks change hue hon to raw marks aur purane final totals mix na hone dein: pehle regenerate karein.</p>
<h3>A4 Portrait print / PDF ke steps</h3>
<ol><li><strong>Print / PDF</strong> dabayein.</li><li>Destination me correct printer ya <strong>Save as PDF</strong> choose karein.</li><li>Paper size <strong>A4</strong>, Layout <strong>Portrait</strong> rakhein. Patrak wali A3/Landscape setting yahan use na karein.</li><li>Browser headers/footers off karein taaki URL/date report ke upar-neeche na aaye. Colored headings chahiye to Background graphics on karein.</li><li>Preview me edges, school heading, saare subject columns aur signature area dekhein. Default scale se shuru karein; clipping ho to margins/fit setting check karein. Preview dekhe bina bulk Print na karein.</li><li>PDF/print ke baad pehli, beech ki aur last student copy spot-check karein; loaded student count aur pages compare karein.</li></ol>
<h3>Numbers aur missing reports samjhein</h3>
<ul><li>Raw maximum/marks 60 hain to <strong>60</strong>, fractional ho to <strong>45.5</strong> jaise dikhenge. Unnecessary .00 nahi.</li><li>Final result ke calculated marks/percentage <strong>81.67</strong> ya <strong>80.00</strong> jaise do decimal tak dikhte hain.</li><li>Sirf grade-only entries wala student numeric marksheet list me nahi aa sakta; correct numeric entry/ABS verify karein.</li><li>Student name/DOB/parents galat hon to Student Information ka record correct karayein; report me displayed text ko browser se edit karna saved correction nahi.</li></ul>
HTML
    ),
    array(
        'slug' => 'exam-a3-patrak-print',
        'title' => '10. Class Patrak: A3 Landscape, Marks Aur Grade View',
        'summary' => 'Nursery-8, High School aur Higher Secondary Patrak ke presets, generated students, Marks/Grade View aur A3 aade print ki checklist.',
        'screen_paths' => 'admin/examworkspace/patrak',
        'keywords' => 'patrak a3 landscape aada horizontal middle nursery 8 high school 9 higher secondary 11 marks view grade view register pdf',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Patrak <strong>generated final results</strong> se banta hai. Same Session, Exam Group, Class, Section ke eligible students ka Generate Result complete karein. School Report Header me class group ka correct Patrak preset selected ho.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; Class Patrak</strong> kholein.</li><li><strong>Session, Exam Group, Class, Section</strong> choose karke <strong>Load Patrak</strong> karein.</li><li>School Code, DISE Code, school/address details aur academic session verify karein.</li><li><strong>Marks View</strong> me exam-wise subject marks, weighted contribution/final figures aur student identity columns check karein. Screen par report chauda ho to horizontal scroll karein.</li><li><strong>Grade View</strong> me co-scholastic activities ke student grades check karein.</li><li>Jo view print karna hai use select rakhein aur <strong>Print / PDF</strong> dabayein. Marks aur Grade dono chahiye to dono views alag-alag print/PDF karein.</li></ol>
<h3>Teeno formats ka selection</h3>
<ul><li><strong>Middle:</strong> Nursery se Class 8 wale class group ka preset.</li><li><strong>High School:</strong> Class 9-10 group ka preset.</li><li><strong>Higher Secondary:</strong> Class 11-12 group ka preset.</li><li>Format galat aaye to <strong>School Report Header &gt; Class Group Report Templates</strong> me correct session/group ka Patrak Format Save karein, phir Patrak reload karein.</li></ul>
<h3>Print setting: A3, A4 nahi</h3>
<ol><li>Printer/PDF destination select karein.</li><li><strong>Paper: A3. Layout: Landscape (aada).</strong> Is class register ko A4 Portrait me fit karke readable format expect na karein.</li><li>Browser Headers and footers off karein. Background graphics zaroorat ke mutabik on karein.</li><li>Preview me first se last column tak visible hai ya nahi dekhein. Actual printer A3 support karta ho aur A3 paper loaded ho.</li><li>Bahut exams/subjects ke case me width badh sakti hai. Fit/scale preview me check karein; unreadably chhota print approve na karein.</li><li>Multiple pages normal ho sakte hain. Student ki row cut ho rahi ho ya columns missing hon to print rok kar preview/settings check karein.</li></ol>
<h3>40 enrolled par Patrak me 1 student kyun?</h3>
<p>Agar sirf ek student complete tha aur uska result generate hua, Patrak me wahi generated student aayega. Baaki ki incomplete marks ko zero karke include nahi kiya jata. Generate Result ki skipped list dekhein, entries complete karein aur same selection dobara generate karein.</p>
<div class="help-note">Ek exam ki interim student report ke liye Print Marksheet use karein. Final Patrak ke liye class-scope final generation zaroori hai. Header/template correction ke baad reload kaafi hai; marks/CCE correction ke baad regenerate karein.</div>
HTML
    ),
    array(
        'slug' => 'exam-class-summary-check',
        'title' => '11. Class Result Summary Aur Final Checking',
        'summary' => 'Total Enrolled aur Result Generated ka fark, Pass/Supplementary/Fail counts aur release se pehle marksheet-Patrak matching.',
        'screen_paths' => 'admin/examworkspace/summary,admin/examworkspace/generate',
        'keywords' => 'class result summary count enrolled generated pass supplementary fail percentage bands mismatch pending final checking',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Same filters par final Generate Result run karein. Current Class Result Summary generated figures dikhata hai; screenshot/reference React app ki tarah isme manually counts bhar kar Save karne ka form nahi hai.</p>
<h3>Step-by-step</h3>
<ol><li><strong>Examinations &gt; Class Result Summary</strong> kholein.</li><li><strong>Session, Exam Group, Class, Section</strong> select karke <strong>Load Summary</strong> karein.</li><li><strong>Total Enrolled:</strong> class-section/session ke active enrolled students ko samjhein.</li><li><strong>Result Generated:</strong> jin students ke final calculated results available hain. Ye daily attendance Present count nahi hai.</li><li><strong>Pass, Supplementary, Fail</strong> ko generated count se reconcile karein. Inka total Result Generated se match hona chahiye.</li><li>Percentage-band counts dekhein. Ye generated result data se aate hain; heading me range ko dekhkar students ke marks manually adjust na karein.</li><li>Same filters par Class Patrak load karein aur generated students/overall result ko match karein.</li><li>Kam-se-kam ek clear Pass, ek boundary case aur available ho to Supplementary/Fail student ki marksheet register se check karein.</li></ol>
<h3>Enrolled aur Generated count alag aaye to</h3>
<p>Example: Enrolled 40, Generated 1, Pass 1 ho to zaroori nahi error ho. Ek complete student generate hua aur 39 incomplete students skip hue ho sakte hain. Generate Result ki skipped list kholkar reason dekhein.</p>
<h3>Release se pehle ye checklist complete karein</h3>
<ol><li>School name/session/class-section sahi.</li><li>Student name, admission/roll aur DOB source record se sahi.</li><li>Raw Theory/Practical/ABS register se match.</li><li>CCE weights school-approved aur total 100%; subject category sahi.</li><li>Final result recent corrections ke baad dobara generated.</li><li>Final totals, percentage, supplementary subjects aur co-scholastic grades check.</li><li>A4 marksheet aur A3 Landscape Patrak PDF preview approved.</li><li>School incharge ki approval ke baad hi distribution/publication.</li></ol>
<div class="help-warning">Count mismatch ko solve karne ke liye duplicate students/results insert na karein aur incomplete students ko fake 0/ABS na dein. Filter, active enrollment, skipped reasons aur last generation check karein.</div>
HTML
    ),
    array(
        'slug' => 'exam-result-screens-rules',
        'title' => '12. Exam Result, Marks Grade Aur CCE Final Ka Fark',
        'summary' => 'Purane Exam Result / Marks Grade aur naye class-wise CCE result me confusion door karein. Current final calculation ki limits aur approval checklist.',
        'screen_paths' => 'admin/examresult,admin/examresult/index,admin/examresult/rules,admin/grade,admin/grade/*',
        'keywords' => 'exam result marks grade cce final rules division percentage pass fail supplementary pending grade bands cbse mp difference',
        'content' => <<<'HTML'
<h3>Kaam ke hisab se screen choose karein</h3>
<ul><li><strong>Student Marks Entry:</strong> exam-wise numeric marks Save karna.</li><li><strong>Student Grade Entry:</strong> student ki grade-only activities Save karna.</li><li><strong>Exam Result:</strong> purana individual/linked-exam result review screen.</li><li><strong>Generate Result:</strong> selected class-section ke session/group ka CCE final calculate karna.</li><li><strong>Marks Grade:</strong> purane exam-type grading bands ka master. Isko Student Grade Entry ya CCE weightage na samjhein.</li></ul>
<h3>Individual Exam Result dekhne ke steps</h3>
<ol><li><strong>Examinations &gt; Exam Result</strong> kholein.</li><li>Exam Group, Exam, Session, Class aur Section select karke <strong>Search</strong> karein.</li><li>Student ke subject-wise entered marks/grade, ABS aur totals check karein.</li><li>Grade-only subject ke liye numeric 0 maximum se percentage nahi banti; grade/dash dekhna normal hai. Blank numeric entry ko actual zero na samjhein.</li><li>CCE final output chahiye to <strong>Generate Result</strong> screen par jaayein, phir Class Result Summary/Patrak use karein. Dono flows ke buttons ko ek hi process na maanein.</li></ol>
<h3>Marks Grade master check karne ke steps</h3>
<ol><li><strong>Examinations &gt; Marks Grade</strong> kholein.</li><li>School ka relevant Exam Type aur existing grade ranges pehle dekhein.</li><li>School-approved grade name, percentage From/To aur applicable fields hi set karein. Duplicate/overlapping ranges se bachein; existing grade ko bina review replace na karein.</li><li>Save ke baad intended individual exam ki sample calculation check karein.</li></ol>
<h3>CCE final ke current rules: zaroor padhein</h3>
<p>Current class-wise engine me Core numeric subjects final total/status me count hote hain. Grade-only activities numeric percentage me include nahi hoti. Final Theory aur Practical ke weighted maximum par 33% ko agle whole number tak round-up karke thresholds liye jate hain. ABS subject ko failed mark kar sakta hai. Failed Core subjects 0 hon to Pass, 1-2 hon to Supplementary, 2 se zyada hon to Fail.</p>
<p>Passing result me current final division bands 60/45/33 aur grade bands 75/60/45/33 hain. <strong>Ye CCE final engine ke current fixed rules hain; Marks Grade master ya legacy Exam Result Rules edit karne se ye automatically change nahi hote.</strong></p>
<div class="help-warning">Dynamic exam names, subjects, weights aur report format ka matlab har CBSE/MP/school rule automatic match hona nahi. School ki policy in current rules se alag ho to incharge/developer se rule support confirm karayein; production result publish na karein. Sirf template/board label badalna calculation policy badalna nahi hai.</div>
HTML
    ),
    array(
        'slug' => 'exam-schedule-admit-cards',
        'title' => '13. Exam Schedule Aur Admit Card Ka Process',
        'summary' => 'Exam date/time se schedule check karein; admit card template choose karke students select aur Generate karein. Final result iske liye zaroori nahi.',
        'screen_paths' => 'admin/exam_schedule,admin/exam_schedule/*,admin/admitcard,admin/admitcard/*,admin/examresult/admitcard',
        'keywords' => 'exam schedule timetable date time duration room admit card design print template generate students',
        'content' => <<<'HTML'
<h3>Pehle taiyari</h3>
<p>Exam create ho, class-section ke subjects ki actual exam date, time, duration aur room details Save hon. Default current date/time ko bina timetable check kiye publish na karein. Schedule/admit card ke liye final result Generate karna zaroori nahi.</p>
<h3>Schedule check</h3>
<ol><li><strong>Examinations &gt; Exam Schedule</strong> kholein.</li><li><strong>Exam Group</strong> aur <strong>Exam</strong> select karke <strong>Search</strong> karein. Is purane screen par alag class/section filter nahi hai; class-section ka exact schedule Add Subjects window me verify karein.</li><li>Subjects, dates, start times, duration aur room ko approved timetable se compare karein.</li><li>Galti ho to Exam Group me us exam ki Add Subjects window ke same Class/Section ka schedule correct karke Save karein.</li><li>Exam Schedule reload karke correction verify karein. Sirf PDF ki date badalna source timetable correction nahi hai.</li></ol>
<h3>Admit card design aur print</h3>
<ol><li><strong>Design Admit Card</strong> kholein. Existing school-approved design ho to reuse karein; har class ke liye duplicate design banana zaroori nahi.</li><li>Naya/edit design zaroori ho to available heading, school details, images aur student-field options school policy ke mutabik bharein; Save karke design list me verify karein.</li><li><strong>Print Admit Card</strong> kholein.</li><li><strong>Exam Group, Exam, Session, Class, Section</strong> aur <strong>Admit Card Template</strong> select karke <strong>Search</strong> karein.</li><li>List ke student names/admission details verify karein. Required students ke checkboxes tick karein; sab chahiye tabhi select-all karein.</li><li><strong>Generate</strong> karein. Generated card me student details, photo, exam headings aur schedule check karein.</li><li>Print preview me selected template ke size/layout ke mutabik print karein. Pehle ek sample print approve karayein, phir bulk print karein.</li></ol>
<h3>List/card missing ho to</h3>
<ul><li>Exam aur Session match karein; exact class-section dobara dekhein.</li><li>Template list blank ho to authorized staff Design Admit Card me design Save kare.</li><li>Student list ke liye current session enrollment aur exam student assignment check karayein. Missing admit card ke liye fake marks enter na karein.</li><li>Generate ke baad popup na khule to browser ka popup-blocked indicator check karein; school site ke liye required popup allow karke retry karein.</li></ul>
HTML
    ),
    array(
        'slug' => 'exam-corrections-new-session',
        'title' => '14. Correction, Reprint Aur Naya Session',
        'summary' => 'Marks/ABS, grade, header ya CCE galat ho to kya edit karein aur kab regenerate karein. Naye session me purane records ko chhede bina setup checklist.',
        'screen_paths' => 'admin/examworkspace/marks,admin/examworkspace/grades,admin/examworkspace/generate,admin/examworkspace/header',
        'keywords' => 'correction edit reprint regenerate new session old result changed marks absent saved blank delete restore rollback',
        'content' => <<<'HTML'
<h3>Correction se pehle</h3>
<ol><li>School incharge ki approval aur corrected mark register lein.</li><li>School, Session, Group, Exam, Class, Section aur student admission no note karein.</li><li>Already issued report ka PDF/date rakh lein. Isse correction ke baad comparison hoga; PDF database backup ka substitute nahi.</li></ol>
<h3>Numeric marks ya ABS correction</h3>
<ol><li>Student Marks Entry me same five filters se Get Subjects karein.</li><li>Correct student-subject ka number edit karein. ABS se Present karna hai to Present select karke Theory/Practical ke required marks bharein.</li><li>Save Marks karein aur reload par verify karein.</li><li>Final result pehle generate hua tha to same Session/Group/Class/Section par <strong>Generate Result</strong> dobara karein.</li><li>Skipped list, Summary, Marksheet aur Patrak reload karke changed figures check karein. Purana already-downloaded PDF apne aap update nahi hoga.</li></ol>
<h3>Grade, identity ya template correction</h3>
<ul><li><strong>Activity grade:</strong> Student Grade Entry ke correct exam/student par edit, Save Grades, reload. Co-scholastic output check karein; numeric total sirf grade edit se nahi badalna chahiye.</li><li><strong>School header/logo/template:</strong> School Report Header ke selected session me correct form Save karein, report reload/reprint karein.</li><li><strong>Student naam/DOB/parents:</strong> authorized staff Student Information source record correct kare, phir report reload kare.</li><li><strong>Maximum/category/CCE weight:</strong> incharge ki approval ke bina na badlein. Source setup correct karein, affected marks limits check karein, affected class-sections regenerate karke full verification karein.</li></ul>
<h3>Naye academic session ke steps</h3>
<ol><li>Current Session sahi select karein; school admin se students ki new-session enrollment/class-section confirm karayein.</li><li>Existing Subjects master reuse karein. Naye saal ke liye same Hindi/Maths duplicate subjects na banayein.</li><li>New-session Subject Groups/class-section mapping verify karein.</li><li>Required exams ki Session, Display Order aur subject Max/Min/schedule configuration check karein.</li><li>Is session ke CCE class groups, weights aur mappings Save/verify karein.</li><li>Is session ka School Report Header aur report templates Save/verify karein.</li><li>Approved entries Save karke ek interim report check karein; final cycle ke end me Generate/Verify/Print karein.</li></ol>
<div class="help-warning">Galat session me genuine marks Save ho gaye hon to unhe blank/0 karke chhupane ki koshish na karein. Work rok kar school admin ko exact filters aur student details batayein. Recovery data-specific hai; direct DB delete, duplicate admission ya poori class ka record removal routine correction nahi.</div>
HTML
    ),
    array(
        'slug' => 'exam-troubleshooting-hinglish',
        'title' => '15. Problem Aaye To: Error Se Solution Tak',
        'summary' => 'Subject Save nahi, blank Time, maximum marks error, CCE blocked, missing marksheet/Patrak, login/permission aur HTTP 500 ki step-by-step checking.',
        'screen_paths' => 'admin/examworkspace/*,admin/examgroup/*,admin/examresult,admin/examresult/index',
        'keywords' => 'error problem save nahi blank time maximum division by zero 500 login permission access denied csrf generation blocked missing print help',
        'content' => <<<'HTML'
<h3>Har issue me pehle ye check karein</h3>
<ol><li>School name aur Current Session dekhein.</li><li>Screen ke Session, Group, Exam (jahan hai), Class, Section check karein.</li><li>Save/Search ke baad success ya exact error padhein. Sirf button dabne ko success na samjhein.</li><li>Repeated Save/Generate clicks na karein; request complete hone dein. Unsaved entries ho to reload se pehle source register sambhal kar rakhein.</li></ol>
<h3>Subjects Included 0 / Grade Only Save nahi</h3>
<ol><li>Correct exam ki Add Subjects window me same class-section Load karein.</li><li>Missing subject, duplicate row, blank Date/Time/Duration aur invalid Max/Min check karein.</li><li>Grade Only ka tick check karke Save karein. Reopen karke tick aur subject rows verify karein.</li><li>Baaki exams me bhi chahiye to unke andar alag Save karein. Guide 03 me full steps hain.</li></ol>
<h3>Please fill out this field / Time blank</h3>
<p>Add Subjects me har selected row ki Time aur Duration dekhein. Default current time actual exam timetable nahi; sahi time bhar kar Save karein. Table me horizontal/vertical scroll karke hidden blank field dhoondhein.</p>
<h3>Obtained marks cannot be more than ...</h3>
<p>Student-subject ka Th/Pr aur heading ka maximum compare karein. Max 60 par 70 allowed nahi. Correct register value bharein. Max sach me wrong ho tab incharge se subject configuration correct karayein; error hatane ke liye limit na badhayein.</p>
<h3>Ek student ki entry par bhi Save block</h3>
<p>All-record requirement nahi hai. Lekin entered practical subject me Theory + Practical pair complete hona chahiye. Invalid 70/60, negative number ya adhura practical cell ko correct karein; poori blank baaki entries ko fake zero na dein.</p>
<h3>No numeric subject / No elective or grade-only subject</h3>
<p>Wrong screen ya setup ho sakta hai. Numeric ke liye Student Marks Entry; Grade Only/Elective ke liye Student Grade Entry. Same exam/class/section ka saved subject configuration aur session mapping guide 01/03 se check karein.</p>
<h3>Generation blocked / Students skipped</h3>
<ol><li>Blocked me <strong>CCE total 100, class assignment, exam mapping, positive weights, Core coverage aur maximum</strong> check karein.</li><li>Skipped list expand karein. Named student ke exact subject/exam ki missing/invalid entry complete karein.</li><li>Ek bhi complete student nahi to final results generate nahi honge. Interim marks ke liye Print Marksheet alag hai.</li><li>Correction ke baad same class-scope Generate Result dobara karein.</li></ol>
<h3>Marks saved, lekin marksheet/final/Patrak missing</h3>
<ul><li>Same filters hain? Save ke baad entry reload par dikh rahi hai?</li><li>Sirf grade-only data se numeric marksheet nahi banti.</li><li>Interim marksheet me final columns nahi honge jab tak final result available nahi.</li><li>Patrak aur Summary generated results use karte hain; skipped students unme nahi aate.</li><li>Marksheet A4 Portrait aur Patrak A3 Landscape preview me check karein.</li></ul>
<h3>Menu/Save nahi dikhta, Access Denied ya login page aata hai</h3>
<ol><li>Login expire ho to normal school login karein, phir screen fresh kholein. Password kisi ko screenshot/message me na bhejein.</li><li>School Super Admin se existing role permissions me required module ka View aur Add/Edit check karayein. Help Center aur exam screen ki permissions alag hain.</li><li>Permission/CSRF bypass na karein. Expired form ko baar-baar submit na karein; normal fresh page par approved entries verify karke retry karein.</li></ol>
<h3>HTTP 500, Division by zero ya half/unstyled page</h3>
<p>Ye sirf marks entry ki validation nahi, technical issue ho sakta hai. Page par record delete/duplicate karke fix na karein. Exact screen URL, time, selected filters, action aur error screenshot school admin ko dein. Authorized admin <strong>application/logs/log-YYYY-MM-DD.php</strong> me same time ki relevant error lines check kare; file na mile to server PHP error log/logging permissions check karaye. Full logs, student lists, DB config ya password public group me na bhejein.</p>
<div class="help-note"><strong>Support note format:</strong> Kaunsi screen? Kaunsa session/group/exam/class/section? Kaunsa button? Expected kya tha? Actual error kya hai? Kab hua? Ek privacy-safe screenshot/relevant error line. Ye details milne se bina baar-baar call kiye issue samajhna aasaan hota hai.</div>
HTML
    ),
    array(
        'slug' => 'exam-staff-daily-checklist',
        'title' => '16. Staff Ki Daily Checklist Aur Training Completion',
        'summary' => 'Teacher, exam incharge aur print operator ka clear handover. Roz ka Save/reload check aur final release se pehle approval checklist.',
        'screen_paths' => 'admin/examworkspace/marks,admin/examworkspace/grades,admin/examworkspace/summary',
        'keywords' => 'daily checklist training complete teacher staff exam incharge print operator handover permission help search',
        'content' => <<<'HTML'
<h3>Teacher: entry karte waqt</h3>
<ol><li>Session, Group, Exam, Class, Section aur student identity match karein.</li><li>Approved register se marks/grades bharein; missing ko 0/ABS na banayein.</li><li>Max limit aur Practical pair check karke Save karein.</li><li>Reload se kam-se-kam updated entries verify karein.</li><li>Pending subjects/students aur corrections ka note exam incharge ko dein. Blank numeric marks ko erase/delete command na samjhein.</li></ol>
<h3>Exam incharge: final run se pehle</h3>
<ol><li>Subject categories, Max/Min aur exam/class-section setup approve karein.</li><li>CCE weights 100%, exam mappings aur current calculation policy school ki need ke mutabik verify karein.</li><li>Complete students ke liye Generate Result karein; skipped list teacher ko action ke saath dein.</li><li>Summary counts, sample manual totals, ABS aur boundary cases verify karein.</li><li>Corrections ke baad affected selection regenerate karein. Wrong selected class par generation na karein.</li><li>School header, report preset aur release approval check karein.</li></ol>
<h3>Print operator: bulk print se pehle</h3>
<ol><li>Latest approved results aur correct filters load karein.</li><li>Marksheet ke liye A4 Portrait; Patrak ke liye A3 Landscape.</li><li>Load Student vs Load All confirm karein; wrong class ki copies print na karein.</li><li>Preview me full columns, student identity, final totals aur school details check karein.</li><li>Sample approve karake bulk print karein; old PDFs ko current result samajhkar distribute na karein.</li></ol>
<h3>Help &amp; Training me apni progress</h3>
<ol><li><strong>Help &amp; Training &gt; Examination</strong> category kholein.</li><li>Guide 00 se order samjhein, phir apni role ki guides padhein.</li><li>Search me problem ke words likhein, jaise <strong>partial save</strong>, <strong>Grade Only</strong>, <strong>100%</strong>, <strong>A3</strong> ya <strong>regenerate</strong>.</li><li>Guide samajhkar <strong>Mark as complete</strong> karein. Progress login staff ki learning record hai, students ki exam completion nahi.</li><li>Working screen ka question-mark button us screen ki relevant guides kholta hai. Wahan se bhi same training articles milte hain.</li></ol>
<div class="help-note">School admin existing Help &amp; Training ke <strong>Manage Content</strong> me authorized local notes edit kar sakta hai. Staff ko conflicting purani printed instructions dene se bachein; school-approved process ko isi help system me maintain karein.</div>
HTML
    ),
);
