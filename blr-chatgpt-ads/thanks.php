<?php
/* ChatGPT Ads: this page is the successful-lead page, so it records one
   "lead_created" conversion. One event ID is shared by the pixel (browser) and
   the Conversions API (server, below) so OpenAI counts the lead once. A reload
   within 10 minutes reuses the same ID, so it is not counted twice. */
if (session_id() === '') { @session_start(); }
$esc_oai_now = time();
if (!empty($_SESSION['esc_oai_lead']) && ($esc_oai_now - $_SESSION['esc_oai_lead']['t']) < 600) {
    $esc_oai_event_id = $_SESSION['esc_oai_lead']['id'];
    $esc_oai_repeat = true;
} else {
    $esc_oai_rand = function_exists('random_bytes') ? bin2hex(random_bytes(4)) : substr(md5(uniqid(mt_rand(), true)), 0, 8);
    $esc_oai_event_id = 'esc-blr-' . $esc_oai_now . '-' . $esc_oai_rand;
    $_SESSION['esc_oai_lead'] = array('id' => $esc_oai_event_id, 't' => $esc_oai_now);
    $esc_oai_repeat = false;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!-- CHATGPT-ADS-PIXEL-START : OpenAI Measurement Pixel (pixel WQTcMM42nwFqLq9todAsCC) -->
<script>
  (function (w, d, s, u) {
    if (w.oaiq) return;
    var q = function () {
      q.q.push(arguments);
    };
    q.q = [];
    w.oaiq = q;
    var js = d.createElement(s);
    js.async = true;
    js.src = u;
    var f = d.getElementsByTagName(s)[0];
    f.parentNode.insertBefore(js, f);
  })(window, document, "script", "https://bzrcdn.openai.com/sdk/oaiq.min.js");

  oaiq("init", {
    pixelId: "WQTcMM42nwFqLq9todAsCC",
  });
</script>
<script>
  oaiq("measure", "lead_created", {
    type: "customer_action",
  }, {
    event_id: "<?php echo htmlspecialchars($esc_oai_event_id, ENT_QUOTES); ?>",
  });
</script>
<!-- CHATGPT-ADS-PIXEL-END -->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>EUROPE STUDY CENTRE</title>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link rel="stylesheet" href="css/responsive.css" type="text/css" media="all" />

<!-------- Banner---------->

<script type="text/javascript" src="js/bann/jquery-1.9.1.min.js"></script>
<script type="text/javascript" src="js/bann/responsiveslides.min.js"></script>

<link href="css/slider.css" rel="stylesheet" type="text/css" />
<script src="js/slider.js" type="text/javascript"></script>
<script type="text/javascript" src="js/vregister.js"></script>
<script>
    $(function () {

      $("#slider1").responsiveSlides({
        auto: true,
        pager: true,
        nav: true,
        speed: 500,
        namespace: "centered-btns"
      });
    });
</script>
<!-------- Brand---------->
<link href="css/brand-style.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="js/jquery.flexisel.js"></script>
<link rel="stylesheet" href="css/webticker.css" type="text/css" media="screen" /> 
<script type="text/javascript" src="js/jquery.webticker.js"></script>
<script type="text/javascript">
$(function(){
	$("#webticker").webTicker();
});
</script>

<!-- START Google Code for Leads Conversion Page added on 22/jan/18-->

<script async src="https://www.googletagmanager.com/gtag/js?id=AW-823956078"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'AW-823956078');
</script>
<!-- Event snippet for Lead conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-823956078/MvstCJbjznoQ7qTyiAM'});
</script>

<!-- END Google Code for Leads Conversion Page added on 22/jan/18-->

<!-- Event snippet for Lead conversion page -->

<script>
  gtag('event', 'conversion', {'send_to': 'AW-823956078/MvstCJbjznoQ7qTyiAM'});
</script>

</head>
<body id="home">
    
    <!-- Event snippet for Website Lead conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-690447943/hI_0CPPisOoBEMfMnckC'});
</script>
<?php include('Header.php');?>

<div class="main1">
	<div class="wrapper1">
    <div id="ban1" >
    <p>
     <span id="banspa">Free Education or Tuition Fees starts from 3 lakhs / Year onwards</span><br />
        <span style="color:#009247; font-size:18px; font-weight:bold">  NO IELTS, TOEFL, GRE, GMAT, SAT</span>  
      </p>
    </div>
</div>
</div>
<div class="main1">
	<div class="wrapper1">

     <div id="serv3">
              <div id="">
                  <img src="images/imgnewlatest.jpg" />
            <!--<h1 id="sp1" >THE SWEDEN</h1>
<p id="sp2"><a href="http://www.highereducationfair.org/shef/shef2016.html" style=" color:#ffffff;">HIGHER EDUCATION FESTA - 2016</a>  </p>-->
         </div>
	 </div>

    <div id="serv3" style="padding-right:1%; float:right;">
    <div style="background:#CCC; width:100%; min-height:300px;">
   <div style="background:#06F; min-height:50px; width:100%"> <p style="color:#ffffff; font-size:22px; padding:10px; text-align:center; margin:0px;">Thank you</p></div>
    <p style="text-align:center; padding:5%"><b style="color:#333">Thank you for submitting enquiry. We will get back to you soon</b> </p>
    </div>

    </div>
	</div>
</div></div>


<div class="main1">
	<div class="wrapper1">
    <div id="serv4">
       <p>Overseas Education Facilitators & Admission co-ordination office Top Ranked Government Universities in Europe Representing 300 + Universities in Schengan Countries</p>
	</div>
   	</div>
</div> 
<?php include('Country.php');?>

<div class="main1">
	<div class="wrapper2">
    <div id="serv2">
    <h3>Education facts of STUDY IN EUROPE</h3>
  
    <ul style="padding-top:0px; margin-top:0px;"><li> Lowest Living expenses.</li>
	<li>  Free Education offered to Eligible students.</li>
	<li> Study in Top Ranked European Government Universities</li>
	<li>  Maximum Exposure towards Research & development in all aspects of Technology.</li>
	<li>  Possibilities to shift between universities in the Schengen countries</li>
	<li> Research Oriented study opportunities</li>
	<li> 95% Practical Oriented Studies</li>
	<li> Medium of Instruction is entirely in English</li>
	<li> International Exposure towards latest in studies and opportunities to increase  individualism</li>
	<li> Updated Syllabus taught for all fields of studies (Engg/Arts & Sciences) for Both Bachelors and Masters level.</li>
	<li> Wide range of Courses and career options to choose from, Industrial tie ups Collaborations of universities, open pathways for students to acquire internships and Post study work options.</li></ul>
	</div>
    <div id="serv2">
    <h3>Why Europe Study Centre?</h3>
  
        <ul style="padding-top:0px; margin-top:0px;"><li>Representing 300+ Universities</li>
        <li>30+ offices in India & Abroad</li>
        <li>Assisted 5000 plus students every year</li>
       <li>Qualified staff and trained counsellors with professional approach.</li>
       <li>Proven track record with standard Advice on Quality Overseas Education</li>
        <li>Perfection in Selection of Course, University & Country matching students profile and aspirations.</li>
        <li>We have offices in abroad and more branches coming up in South Asia</li>
        <li>All services and Guidance under one roof</li>
     <li>Counseling & Decision Making</li>
 <li>University and Program Selection</li>
 <li>Document Preparation & Admission</li>
 <li>Visa Documentation and Guidance</li></ul>
    </div>
	</div>
</div>  
<?php include('Brands.php');?>
<?php include('Footer.php');?>
</body>
</html>
<?php
/* ChatGPT Ads Conversions API: sent after the page is delivered, so the visitor
   never waits on it. Key comes from chatgpt-capi-config.php (never in the page). */
if (!$esc_oai_repeat) {
    require_once __DIR__ . '/chatgpt-capi.php';
    if (session_id() !== '') { session_write_close(); }
    if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); }
    esc_oai_send_lead($esc_oai_event_id);
}
?>
