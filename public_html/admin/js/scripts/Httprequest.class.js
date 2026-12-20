
var hpReq = new Object();

hpReq.activeUrlBody = "";
hpReq.activeUrlLeft = "";

hpReq.spinner = function() {
  if(!document.getElementById('hp-spinner-style')) {
    var s = document.createElement('style');
    s.id = 'hp-spinner-style';
    s.type = 'text/css';
    s.appendChild(document.createTextNode(
      '.hp-spinner{width:40px;height:40px;margin:6px auto;text-align:center;}'
      + '.hp-spinner span{display:inline-block;width:28px;height:28px;box-sizing:border-box;'
      + 'border:4px solid rgba(0,0,0,0.15);border-top-color:#2b6a86;border-radius:50%;'
      + 'animation:hp-spin 0.8s linear infinite;}'
      + '@keyframes hp-spin{to{transform:rotate(360deg);}}'
    ));
    var head = document.getElementsByTagName('head')[0];
    if(head) { head.appendChild(s); }
  }
  return '<div class="hp-spinner" role="status" aria-label="Loading"><span></span></div>';
};

hpReq.createXMLHttpRequest = function() {
	
   try { return new XMLHttpRequest(); } catch(e) {}
   try { return new ActiveXObject("Msxml2.XMLHTTP"); } catch (e) {}
   alert("XMLHttpRequest not supported");
  
   return null;
 }

 
 hpReq.getData = function(url,contentDiv){
	 
//	 document.getElementById('exlTarTd').innerHTML = "";
hpReq.activeUrlBody = url;
tt = url.indexOf("?");

if(tt == -1){
	url = url+"?d="+new Date().getTime();
	
	}else{
		url = url+"&d"+new Date().getTime();
		
		}

	document.getElementById(contentDiv).innerHTML = hpReq.spinner();

	 xhReq.open("GET", url, true);

 
 
 xhReq.onreadystatechange = function() {
   if (xhReq.readyState != 4)  { return; }
   var serverResponse = xhReq.responseText;

 
//alert(serverResponse);
/*first = serverResponse.indexOf("///")+3;
last = serverResponse.lastIndexOf("///")-3;

var tt = serverResponse.substr(first,last);
hh = "sss";*/
  document.getElementById(contentDiv).innerHTML = serverResponse;
	
  
 

 }
 
 
 
 
xhReq.send(null);
	 }
	 
	 
	 hpReq.getData1 = function(url,contentDiv){
hpReq.activeUrlBody = url;
//document.getElementById('exlTarTd').innerHTML = "";
tt = url.indexOf("?");

if(tt == -1){
	url = url+"?d="+new Date().getTime();
	
	}else{
		url = url+"&d"+new Date().getTime();
		
		}

	document.getElementById(contentDiv).innerHTML = hpReq.spinner();

	 xhReq1.open("GET", url, true);

 
 
 xhReq1.onreadystatechange = function() {
   if (xhReq1.readyState != 4)  { return; }
   var serverResponse = xhReq1.responseText;

 

	  document.getElementById(contentDiv).innerHTML = serverResponse;
	
  
 

 }
 
 
 
 
xhReq1.send(null);
	 }
	  
	 
	 
	 
hpReq.getXmlData = function(url,contentDiv){ 
tree = null;
//document.getElementById('exlTarTd').innerHTML = "";

tt = url.indexOf("?");

if(tt == -1){
	url = url+"?d="+new Date().getTime();
	
	}else{
		url = url+"&d"+new Date().getTime();
		
		}


document.getElementById(contentDiv).innerHTML = hpReq.spinner();
xhReq.open("GET", url, true);
xhReq.onreadystatechange = function() {
if (xhReq.readyState != 4)  { return; }
var serverResponse = xhReq.responseText;

xmlDoc = Tree_Creator.convertToXML(serverResponse);

tree = Tree_Creator.createTree(xmlDoc);

document.getElementById(contentDiv).innerHTML = tree;

 }
 
xhReq.send(null);
	 }
	 
	 
	 
	 
hpReq.getCatXmlData = function(url,contentDiv){ 
tree = null;
//document.getElementById('exlTarTd').innerHTML = "";

tt = url.indexOf("?");

if(tt == -1){
	url = url+"?d="+new Date().getTime();
	
	}else{
		url = url+"&d"+new Date().getTime();
		
		}


document.getElementById(contentDiv).innerHTML = hpReq.spinner();
xhReq2.open("GET", url, true);
xhReq2.onreadystatechange = function() {
if (xhReq2.readyState != 4)  { return; }
var serverResponse = xhReq2.responseText;

xmlDoc = Tree_Creator.convertToXML(serverResponse);

tree = Tree_Creator.createTree(xmlDoc);

document.getElementById(contentDiv).innerHTML = tree;

 }
 
xhReq2.send(null);
	 }	 
	 
	 
	
	 
var xhReq = null;
var xhReq1 = null;
var xhReq2 = null;

	

  
	
 xhReq = hpReq.createXMLHttpRequest();
  xhReq1 = hpReq.createXMLHttpRequest();
  xhReq2 = hpReq.createXMLHttpRequest();
 
  


 
