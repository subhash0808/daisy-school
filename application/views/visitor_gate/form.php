<?php
$value = function ($key, $default = '') use ($school) {
    if (is_object($school) && isset($school->{$key})) return $school->{$key};
    if (is_array($school) && isset($school[$key])) return $school[$key];
    return $default;
};
$school_name = $value('name', 'School Visitor Gate');
$school_logo = $value('image');
$logo_url = $school_logo ? base_url('uploads/school_content/logo/' . rawurlencode($school_logo)) : '';
$csrf_name = $this->security->get_csrf_token_name();
$csrf_hash = $this->security->get_csrf_hash();
$classes = isset($classes) && is_array($classes) ? $classes : array();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Visitor Gate Pass | <?php echo html_escape($school_name); ?></title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#eef2f6;color:#172033;font-family:Arial,sans-serif}.shell{max-width:760px;margin:0 auto;min-height:100vh;background:#fff}.header{display:flex;gap:14px;align-items:center;padding:20px 22px;background:#111827;color:#fff;border-bottom:4px solid #0ea5a4}.logo{width:58px;height:58px;object-fit:contain;background:#fff;border-radius:6px;padding:4px}.header h1{font-size:20px;margin:0 0 4px}.header p{font-size:13px;margin:0;color:#cbd5e1}.body{padding:20px}.notice{padding:12px 14px;background:#eff6ff;border-left:4px solid #0284c7;margin-bottom:18px;font-size:14px}.error{padding:12px 14px;background:#fff1f2;border-left:4px solid #e11d48;color:#9f1239;margin-bottom:18px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.wide{grid-column:1/-1}label{display:block;font-size:13px;font-weight:700;margin-bottom:6px}.req{color:#dc2626}.control{width:100%;min-height:44px;border:1px solid #cbd5e1;border-radius:4px;padding:10px 12px;font-size:15px;background:#fff}.control:focus{outline:2px solid #99f6e4;border-color:#0f766e}.student-card{display:none;grid-template-columns:1fr 1fr;gap:8px;background:#f0fdf4;border:1px solid #86efac;padding:14px;border-radius:6px}.student-card strong{display:block;font-size:12px;color:#64748b;margin-bottom:3px}.lookup-row{display:grid;grid-template-columns:1fr auto;gap:8px}.lookup-mode{display:flex;border:1px solid #cbd5e1;border-radius:4px;overflow:hidden;margin-bottom:14px}.lookup-mode button{flex:1;border:0;background:#f8fafc;padding:11px 8px;font-weight:700;color:#475569;cursor:pointer}.lookup-mode button.active{background:#172033;color:#fff}.lookup-panel{display:none}.lookup-panel.active{display:block}.search-results{display:none;margin-top:8px;border:1px solid #cbd5e1;border-radius:4px;max-height:230px;overflow:auto;background:#fff}.search-result{display:block;width:100%;border:0;border-bottom:1px solid #e2e8f0;background:#fff;padding:11px 12px;text-align:left;cursor:pointer}.search-result:last-child{border-bottom:0}.search-result:hover,.search-result:focus{background:#f0fdfa}.search-result strong{display:block}.search-result small{color:#64748b}.btn{border:0;border-radius:4px;padding:11px 18px;font-weight:700;cursor:pointer}.btn-dark{background:#172033;color:#fff}.btn-light{background:#e2e8f0;color:#172033}.btn-submit{width:100%;background:#07845f;color:#fff;font-size:16px;padding:14px}.signature-wrap{border:1px solid #cbd5e1;border-radius:4px;background:#fff}.signature-wrap canvas{display:block;width:100%;height:150px;touch-action:none}.signature-tools{display:flex;justify-content:space-between;align-items:center;padding:8px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b}.consent{display:flex;gap:9px;align-items:flex-start;font-size:13px}.consent input{margin-top:2px}.footer{text-align:center;color:#64748b;font-size:12px;padding:20px}.optional{font-weight:400;color:#64748b}.loading{opacity:.65;pointer-events:none}@media(max-width:600px){.grid{grid-template-columns:1fr}.wide{grid-column:auto}.body{padding:16px}.header{padding:16px}.student-card{grid-template-columns:1fr}}
    </style>
</head>
<body>
<main class="shell">
    <header class="header">
        <?php if ($logo_url) { ?><img class="logo" src="<?php echo html_escape($logo_url); ?>" alt="School logo"><?php } ?>
        <div><h1><?php echo html_escape($school_name); ?></h1><p>Visitor self-registration and gate pass</p></div>
    </header>
    <section class="body">
        <div class="notice">Find the student by admission number or by class and student name. Visit date and time are recorded automatically by the school server.</div>
        <?php if (!empty($error)) { ?><div class="error"><?php echo html_escape($error); ?></div><?php } ?>
        <form id="visitor-form" method="post" enctype="multipart/form-data" action="<?php echo site_url('visitor/gate/' . $gate_token . '/submit'); ?>">
            <input type="hidden" name="<?php echo html_escape($csrf_name); ?>" value="<?php echo html_escape($csrf_hash); ?>">
            <input type="hidden" name="signature_data" id="signature-data">
            <div class="grid">
                <div class="wide">
                    <label>Find Student <span class="req">*</span></label>
                    <div class="lookup-mode" role="group" aria-label="Student lookup method">
                        <button type="button" class="active" data-mode="admission">Admission No</button>
                        <button type="button" data-mode="name">Class &amp; Student Name</button>
                    </div>
                    <div class="lookup-panel active" id="admission-panel">
                        <div class="lookup-row">
                            <input class="control" id="admission-no" name="admission_no" maxlength="100" value="<?php echo html_escape(set_value('admission_no')); ?>" autocomplete="off" placeholder="Enter admission / scholar number">
                            <button class="btn btn-dark" type="button" id="lookup-btn">Verify</button>
                        </div>
                    </div>
                    <div class="lookup-panel" id="name-panel">
                        <div class="grid">
                            <div><label for="student-class">Class</label><select class="control" id="student-class"><option value="">Select Class</option><?php foreach ($classes as $class) { ?><option value="<?php echo (int) $class['id']; ?>"><?php echo html_escape($class['class']); ?></option><?php } ?></select></div>
                            <div><label for="student-search">Student Name</label><div class="lookup-row"><input class="control" id="student-search" maxlength="100" autocomplete="off" placeholder="Enter at least 2 letters"><button class="btn btn-dark" type="button" id="student-search-btn">Search</button></div></div>
                        </div>
                        <div class="search-results" id="student-results"></div>
                    </div>
                    <small id="lookup-message"></small>
                </div>
                <div class="student-card wide" id="student-card">
                    <div><strong>Student Name</strong><span id="student-name"></span></div>
                    <div><strong>Class / Section</strong><span id="class-section"></span></div>
                </div>
                <div><label for="visitor-name">Visitor Name <span class="req">*</span></label><input class="control" id="visitor-name" name="visitor_name" maxlength="150" value="<?php echo html_escape(set_value('visitor_name')); ?>" required></div>
                <div><label for="relation">Relation <span class="req">*</span></label><input class="control" id="relation" name="relation" maxlength="80" placeholder="e.g. Father, Mother, Guardian" value="<?php echo html_escape(set_value('relation')); ?>" required></div>
                <div><label for="contact-no">Contact No <span class="req">*</span></label><input class="control" id="contact-no" name="contact_no" inputmode="numeric" pattern="[0-9]{10,15}" maxlength="15" value="<?php echo html_escape(set_value('contact_no')); ?>" required></div>
                <div><label for="persons">Number of Persons <span class="req">*</span></label><input class="control" id="persons" name="number_of_persons" type="number" min="1" max="10" value="<?php echo html_escape(set_value('number_of_persons', '1')); ?>" required></div>
                <div><label for="id-type">ID Proof <span class="optional">(optional)</span></label><select class="control" id="id-type" name="id_proof_type"><option value="">Not provided</option><?php foreach (array('Aadhaar','Driving Licence','Voter ID','PAN Card','Passport','Other') as $type) { ?><option value="<?php echo $type; ?>" <?php echo set_select('id_proof_type', $type); ?>><?php echo $type; ?></option><?php } ?></select></div>
                <div><label for="id-number">ID Proof Number <span class="optional">(optional)</span></label><input class="control" id="id-number" name="id_proof_number" maxlength="100" value="<?php echo html_escape(set_value('id_proof_number')); ?>"></div>
                <?php if ($allow_id_proof_upload) { ?><div class="wide"><label for="id-file">ID Proof Photo / PDF <small>(optional, max 2 MB)</small></label><input class="control" id="id-file" name="id_proof_file" type="file" accept="image/jpeg,image/png,application/pdf"></div><?php } ?>
                <div class="wide"><label for="reason">Visit Reason <span class="req">*</span></label><textarea class="control" id="reason" name="visit_reason" rows="3" maxlength="500" required><?php echo html_escape(set_value('visit_reason')); ?></textarea></div>
                <div class="wide"><label>Signature <span class="req">*</span></label><div class="signature-wrap"><canvas id="signature"></canvas><div class="signature-tools"><span>Sign inside the box</span><button class="btn btn-light" type="button" id="clear-signature">Clear</button></div></div></div>
                <label class="consent wide"><input type="checkbox" name="consent" value="1" required><span>I confirm that the information is correct and consent to its use for school safety and visitor management.</span></label>
                <div class="wide"><button class="btn btn-submit" id="submit-btn" type="submit">Submit Visitor Request</button></div>
            </div>
        </form>
    </section>
    <footer class="footer">No app is required. This form opens securely in your mobile browser.</footer>
</main>
<script>
(function(){
    var csrfName=<?php echo json_encode($csrf_name); ?>, csrfHash=<?php echo json_encode($csrf_hash); ?>;
    var lookupUrl=<?php echo json_encode(site_url('visitor/gate/' . $gate_token . '/lookup')); ?>;
    var studentSearchUrl=<?php echo json_encode(site_url('visitor/gate/' . $gate_token . '/students')); ?>;
    var btn=document.getElementById('lookup-btn'), admission=document.getElementById('admission-no'), card=document.getElementById('student-card'), message=document.getElementById('lookup-message');
    function updateCsrf(data){
        if(data&&data._csrf){
            csrfName=data._csrf.name;csrfHash=data._csrf.hash;
            var csrfInput=document.querySelector('#visitor-form input[name="'+csrfName+'"]');
            if(csrfInput)csrfInput.value=csrfHash;
        }
    }
    function showStudent(student){
        admission.value=student.admission_no;
        document.getElementById('student-name').textContent=student.student_name;
        document.getElementById('class-section').textContent=student.class_section;
        card.style.display='grid';message.textContent='Student verified.';message.style.color='#047857';
        document.getElementById('student-results').style.display='none';
    }
    function lookup(){
        if(!admission.value.trim()){message.textContent='Enter admission number.';return;}
        btn.disabled=true;message.textContent='Checking...';card.style.display='none';
        var body=new URLSearchParams();body.append('admission_no',admission.value.trim());body.append(csrfName,csrfHash);
        fetch(lookupUrl,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest','Content-Type':'application/x-www-form-urlencoded'},body:body.toString()})
        .then(function(r){return r.json().then(function(j){return {ok:r.ok,data:j};});})
        .then(function(result){
            updateCsrf(result.data);
            if(!result.ok||!result.data.success)throw new Error(result.data.message||'Student not found.');
            showStudent(result.data.student);
        })
        .catch(function(e){message.textContent=e.message;message.style.color='#b91c1c';})
        .finally(function(){btn.disabled=false;});
    }
    btn.addEventListener('click',lookup);admission.addEventListener('change',function(){card.style.display='none';});

    Array.prototype.forEach.call(document.querySelectorAll('.lookup-mode button'),function(modeBtn){modeBtn.addEventListener('click',function(){
        Array.prototype.forEach.call(document.querySelectorAll('.lookup-mode button'),function(x){x.classList.remove('active');});
        Array.prototype.forEach.call(document.querySelectorAll('.lookup-panel'),function(x){x.classList.remove('active');});
        modeBtn.classList.add('active');document.getElementById(modeBtn.getAttribute('data-mode')+'-panel').classList.add('active');
        admission.value='';card.style.display='none';message.textContent='';document.getElementById('student-results').style.display='none';
    });});

    var studentSearchBtn=document.getElementById('student-search-btn'), studentSearch=document.getElementById('student-search'), studentClass=document.getElementById('student-class'), results=document.getElementById('student-results');
    function searchStudents(){
        var term=studentSearch.value.trim();
        if(!studentClass.value||term.length<2){message.textContent='Select a class and enter at least 2 letters of the student name.';message.style.color='#b91c1c';return;}
        studentSearchBtn.disabled=true;message.textContent='Searching...';message.style.color='#475569';results.style.display='none';
        var body=new URLSearchParams();body.append('class_id',studentClass.value);body.append('student_name',term);body.append(csrfName,csrfHash);
        fetch(studentSearchUrl,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest','Content-Type':'application/x-www-form-urlencoded'},body:body.toString()})
        .then(function(r){return r.json().then(function(j){return {ok:r.ok,data:j};});})
        .then(function(result){
            updateCsrf(result.data);
            if(!result.ok||!result.data.success)throw new Error(result.data.message||'Student search failed.');
            results.innerHTML='';
            if(!result.data.students.length){message.textContent=result.data.message||'No matching student found.';message.style.color='#b91c1c';return;}
            result.data.students.forEach(function(student){
                var item=document.createElement('button');item.type='button';item.className='search-result';
                var title=document.createElement('strong');title.textContent=student.student_name;
                var meta=document.createElement('small');meta.textContent=student.class_section+' | Admission No: '+student.admission_no;
                item.appendChild(title);item.appendChild(meta);item.addEventListener('click',function(){showStudent(student);});results.appendChild(item);
            });
            results.style.display='block';message.textContent='Select the correct student from the results.';message.style.color='#475569';
        })
        .catch(function(e){message.textContent=e.message;message.style.color='#b91c1c';})
        .finally(function(){studentSearchBtn.disabled=false;});
    }
    studentSearchBtn.addEventListener('click',searchStudents);studentSearch.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();searchStudents();}});studentClass.addEventListener('change',function(){results.style.display='none';admission.value='';card.style.display='none';});

    var canvas=document.getElementById('signature'),ctx=canvas.getContext('2d'),drawing=false,signed=false;
    function resize(){var ratio=Math.max(window.devicePixelRatio||1,1),rect=canvas.getBoundingClientRect();var old=signed?canvas.toDataURL():null;canvas.width=rect.width*ratio;canvas.height=150*ratio;ctx.scale(ratio,ratio);ctx.lineWidth=2;ctx.lineCap='round';ctx.strokeStyle='#111827';if(old){var img=new Image();img.onload=function(){ctx.drawImage(img,0,0,rect.width,150);};img.src=old;}}
    function point(e){var r=canvas.getBoundingClientRect(),t=e.touches?e.touches[0]:e;return{x:t.clientX-r.left,y:t.clientY-r.top};}
    function start(e){e.preventDefault();drawing=true;var p=point(e);ctx.beginPath();ctx.moveTo(p.x,p.y);}
    function move(e){if(!drawing)return;e.preventDefault();var p=point(e);ctx.lineTo(p.x,p.y);ctx.stroke();signed=true;}
    function end(){drawing=false;}
    ['mousedown','touchstart'].forEach(function(x){canvas.addEventListener(x,start,{passive:false});});['mousemove','touchmove'].forEach(function(x){canvas.addEventListener(x,move,{passive:false});});['mouseup','mouseleave','touchend'].forEach(function(x){canvas.addEventListener(x,end);});
    document.getElementById('clear-signature').addEventListener('click',function(){ctx.clearRect(0,0,canvas.width,canvas.height);signed=false;});window.addEventListener('resize',resize);resize();
    document.getElementById('visitor-form').addEventListener('submit',function(e){if(!admission.value.trim()){e.preventDefault();alert('Please verify or select a student.');return;}if(!signed){e.preventDefault();alert('Please provide your signature.');return;}document.getElementById('signature-data').value=canvas.toDataURL('image/png');document.getElementById('submit-btn').disabled=true;document.getElementById('submit-btn').textContent='Submitting...';});
})();
</script>
</body>
</html>
