//Edit these two lines.Phone format: 254XXXXXXXX
const NAME = "Mama Fua"
const PHONE = "2541616180";

const $ = id => document.getElementById(id);
const SAVED = ["who","tel","where"];

$("name"). textContent = NAME;
if(PHONE) { $("call").href = "tel:+" + PHONE; $("call").hidden = false; }

//No past dates
const d = new Date();
$("day").min = new Date(d - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);

//Remember returning customers
SAVED.forEach (id => { try{ $(id).value = localStorage.getItem(id) || "";} catch {} });

$("req").addEventListener("submit", e =>  {
  e.preventDefault();
  const s = [...document.querySelectorAll("[name=s]:checked")].map(x => x.value);
  if (!s.length) { $("msg").textContent = "Pick at least one service."; return; }
  SAVED.forEach (id => { try{ $(id).value = localStorage.getItem(id) || "";} catch {} });
  
  const text = [
     `Hello ${NAME}, I'd like to book.`,
     `Services: ${s.join(",")}(${$("size").value})`,
     `Name: ${$("who").value}`,
     `Phone: ${$("tel").value}`,
     `Location: ${$("where").value}`,
     `When: ${$("day").value},${$("time").value}`,
     $("note").value && `Note: ${$("note").value}`
  ].filter(Boolean).join("\n");

  const url = `https://wa.me/${PHONE}?text=${encodeURIComponent(text)}`; 
  const a = Object.assign(document.createElement("a"),{href:url,target:"_blank",rel:"noopener",textContent:"Open WhatsApp"});
  $("msg").replaceChildren("Your request is ready. ",a," and press send.");
  a.click();
});
