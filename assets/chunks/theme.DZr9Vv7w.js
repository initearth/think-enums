import{d as y,c as u,r as v,n as w,o as i,a as Q,t as S,b as $,w as g,T as qe,e as k,_ as I,u as rt,i as ct,f as ut,g as Ge,h as _,j as o,k as c,l as re,m as Oe,p as N,q as ne,s as Pe,v as te,x as je,y as Ke,z as dt,A as mt,F as O,B as U,C as le,D as Te,E,G as Ln,H as Z,I as In,J as Se,K as ie,L as Le,M as vt,N as wn,O as ht,P as ze,Q as xn,R as Ie,S as ft,U as Vn,V as An,W as pt,X as gt,Y as Cn,Z as bt,$ as kt,a0 as _t,a1 as yt}from"./framework.CTtj3ffA.js";const $t=y({__name:"VPBadge",props:{text:{},type:{default:"tip"}},setup(e){return(n,t)=>(i(),u("span",{class:w(["VPBadge",e.type])},[v(n.$slots,"default",{},()=>[Q(S(e.text),1)])],2))}}),Et={key:0,class:"VPBackdrop"},Pt=y({__name:"VPBackdrop",props:{show:{type:Boolean}},setup(e){return(n,t)=>(i(),$(qe,{name:"fade"},{default:g(()=>[e.show?(i(),u("div",Et)):k("",!0)]),_:1}))}}),Tt=I(Pt,[["__scopeId","data-v-c79a1216"]]),M=rt;function St(e,n){let t,s=!1;return()=>{t&&clearTimeout(t),s?t=setTimeout(e,n):(e(),(s=!0)&&setTimeout(()=>s=!1,n))}}function Be(e){return e.startsWith("/")?e:`/${e}`}function We(e){const{pathname:n,search:t,hash:s,protocol:a}=new URL(e,"http://a.com");if(ct(e)||e.startsWith("#")||!a.startsWith("http")||!ut(n))return e;const{site:d}=M(),m=n.endsWith("/")||n.endsWith(".html")?e:e.replace(/(?:(^\.+)\/)?.*$/,`$1${n.replace(/(\.md)?$/,d.value.cleanUrls?"":".html")}${t}${s}`);return Ge(m)}function he({correspondingLink:e=!1}={}){const{site:n,localeIndex:t,page:s,theme:a,hash:d}=M(),m=_(()=>{var f,L;return{label:(f=n.value.locales[t.value])==null?void 0:f.label,link:((L=n.value.locales[t.value])==null?void 0:L.link)||(t.value==="root"?"/":`/${t.value}/`)}});return{localeLinks:_(()=>Object.entries(n.value.locales).flatMap(([f,L])=>m.value.label===L.label?[]:{text:L.label,link:Lt(L.link||(f==="root"?"/":`/${f}/`),a.value.i18nRouting!==!1&&e,s.value.relativePath.slice(m.value.link.length-1),!n.value.cleanUrls)+d.value})),currentLang:m}}function Lt(e,n,t,s){return n?e.replace(/\/$/,"")+Be(t.replace(/(^|\/)index\.md$/,"$1").replace(/\.md$/,s?".html":"")):e}const It={class:"NotFound"},wt={class:"code"},xt={class:"title"},Vt={class:"quote"},At={class:"action"},Ct=["href","aria-label"],Mt=y({__name:"NotFound",setup(e){const{theme:n}=M(),{currentLang:t}=he();return(s,a)=>{var d,m,h,f,L;return i(),u("div",It,[o("p",wt,S(((d=c(n).notFound)==null?void 0:d.code)??"404"),1),o("h1",xt,S(((m=c(n).notFound)==null?void 0:m.title)??"PAGE NOT FOUND"),1),a[0]||(a[0]=o("div",{class:"divider"},null,-1)),o("blockquote",Vt,S(((h=c(n).notFound)==null?void 0:h.quote)??"But if you don't change your direction, and if you keep looking, you may end up where you are heading."),1),o("div",At,[o("a",{class:"link",href:c(Ge)(c(t).link),"aria-label":((f=c(n).notFound)==null?void 0:f.linkLabel)??"go to home"},S(((L=c(n).notFound)==null?void 0:L.linkText)??"Take me home"),9,Ct)])])}}}),Nt=I(Mt,[["__scopeId","data-v-d6be1790"]]);function Mn(e,n){if(Array.isArray(e))return $e(e);if(e==null)return[];n=Be(n);const t=Object.keys(e).sort((a,d)=>d.split("/").length-a.split("/").length).find(a=>n.startsWith(Be(a))),s=t?e[t]:[];return Array.isArray(s)?$e(s):$e(s.items,s.base)}function Ht(e){const n=[];let t=0;for(const s in e){const a=e[s];if(a.items){t=n.push(a);continue}n[t]||n.push({items:[]}),n[t].items.push(a)}return n}function Rt(e){const n=[];function t(s){for(const a of s)a.text&&a.link&&n.push({text:a.text,link:a.link,docFooterText:a.docFooterText}),a.items&&t(a.items)}return t(e),n}function De(e,n){return Array.isArray(n)?n.some(t=>De(e,t)):re(e,n.link)?!0:n.items?De(e,n.items):!1}function $e(e,n){return[...e].map(t=>{const s={...t},a=s.base||n;return a&&s.link&&(s.link=a+s.link),s.items&&(s.items=$e(s.items,a)),s})}function se(){const{frontmatter:e,page:n,theme:t}=M(),s=Oe("(min-width: 960px)"),a=N(!1),d=_(()=>{const C=t.value.sidebar,A=n.value.relativePath;return C?Mn(C,A):[]}),m=N(d.value);ne(d,(C,A)=>{JSON.stringify(C)!==JSON.stringify(A)&&(m.value=d.value)});const h=_(()=>e.value.sidebar!==!1&&m.value.length>0&&e.value.layout!=="home"),f=_(()=>L?e.value.aside==null?t.value.aside==="left":e.value.aside==="left":!1),L=_(()=>e.value.layout==="home"?!1:e.value.aside!=null?!!e.value.aside:t.value.aside!==!1),V=_(()=>h.value&&s.value),P=_(()=>h.value?Ht(m.value):[]);function x(){a.value=!0}function R(){a.value=!1}function H(){a.value?R():x()}return{isOpen:a,sidebar:m,sidebarGroups:P,hasSidebar:h,hasAside:L,leftAside:f,isSidebarEnabled:V,open:x,close:R,toggle:H}}function Ot(e,n){let t;Pe(()=>{t=e.value?document.activeElement:void 0}),te(()=>{window.addEventListener("keyup",s)}),je(()=>{window.removeEventListener("keyup",s)});function s(a){a.key==="Escape"&&e.value&&(n(),t==null||t.focus())}}function Bt(e){const{page:n,hash:t}=M(),s=N(!1),a=_(()=>e.value.collapsed!=null),d=_(()=>!!e.value.link),m=N(!1),h=()=>{m.value=re(n.value.relativePath,e.value.link)};ne([n,e,t],h),te(h);const f=_(()=>m.value?!0:e.value.items?De(n.value.relativePath,e.value.items):!1),L=_(()=>!!(e.value.items&&e.value.items.length));Pe(()=>{s.value=!!(a.value&&e.value.collapsed)}),Ke(()=>{(m.value||f.value)&&(s.value=!1)});function V(){a.value&&(s.value=!s.value)}return{collapsed:s,collapsible:a,isLink:d,isActiveLink:m,hasActiveLink:f,hasChildren:L,toggle:V}}function Dt(){const{hasSidebar:e}=se(),n=Oe("(min-width: 960px)"),t=Oe("(min-width: 1280px)");return{isAsideEnabled:_(()=>!t.value&&!n.value?!1:e.value?t.value:n.value)}}const Ut=/\b(?:VPBadge|header-anchor|footnote-ref|ignore-header)\b/,Ue=[];function Nn(e){return typeof e.outline=="object"&&!Array.isArray(e.outline)&&e.outline.label||e.outlineTitle||"On this page"}function Qe(e){const n=[...document.querySelectorAll(".VPDoc :where(h1,h2,h3,h4,h5,h6)")].filter(t=>t.id&&t.hasChildNodes()).map(t=>{const s=Number(t.tagName[1]);return{element:t,title:Ft(t),link:"#"+t.id,level:s}});return qt(n,e)}function Ft(e){let n="";for(const t of e.childNodes)if(t.nodeType===1){if(Ut.test(t.className))continue;n+=t.textContent}else t.nodeType===3&&(n+=t.textContent);return n.trim()}function qt(e,n){if(n===!1)return[];const t=(typeof n=="object"&&!Array.isArray(n)?n.level:n)||2,[s,a]=typeof t=="number"?[t,t]:t==="deep"?[2,6]:t;return Kt(e,s,a)}function Gt(e,n){const{isAsideEnabled:t}=Dt(),s=St(d,100);let a=null;te(()=>{requestAnimationFrame(d),window.addEventListener("scroll",s)}),dt(()=>{m(location.hash)}),je(()=>{window.removeEventListener("scroll",s)});function d(){if(!t.value)return;const h=window.scrollY,f=window.innerHeight,L=document.body.offsetHeight,V=Math.abs(h+f-L)<1,P=Ue.map(({element:R,link:H})=>({link:H,top:jt(R)})).filter(({top:R})=>!Number.isNaN(R)).sort((R,H)=>R.top-H.top);if(!P.length){m(null);return}if(h<1){m(null);return}if(V){m(P[P.length-1].link);return}let x=null;for(const{link:R,top:H}of P){if(H>h+mt()+4)break;x=R}m(x)}function m(h){a&&a.classList.remove("active"),h==null?a=null:a=e.value.querySelector(`a[href="${decodeURIComponent(h)}"]`);const f=a;f?(f.classList.add("active"),n.value.style.top=f.offsetTop+39+"px",n.value.style.opacity="1"):(n.value.style.top="33px",n.value.style.opacity="0")}}function jt(e){let n=0;for(;e!==document.body;){if(e===null)return NaN;n+=e.offsetTop,e=e.offsetParent}return n}function Kt(e,n,t){Ue.length=0;const s=[],a=[];return e.forEach(d=>{const m={...d,children:[]};let h=a[a.length-1];for(;h&&h.level>=m.level;)a.pop(),h=a[a.length-1];if(m.element.classList.contains("ignore-header")||h&&"shouldIgnore"in h){a.push({level:m.level,shouldIgnore:!0});return}m.level>t||m.level<n||(Ue.push({element:m.element,link:m.link}),h?h.children.push(m):s.push(m),a.push(m))}),s}const zt=["href","title"],Wt=y({__name:"VPDocOutlineItem",props:{headers:{},root:{type:Boolean}},setup(e){function n({target:t}){const s=t.href.split("#")[1],a=document.getElementById(decodeURIComponent(s));a==null||a.focus({preventScroll:!0})}return(t,s)=>{const a=le("VPDocOutlineItem",!0);return i(),u("ul",{class:w(["VPDocOutlineItem",e.root?"root":"nested"])},[(i(!0),u(O,null,U(e.headers,({children:d,link:m,title:h})=>(i(),u("li",null,[o("a",{class:"outline-link",href:m,onClick:n,title:h},S(h),9,zt),d!=null&&d.length?(i(),$(a,{key:0,headers:d},null,8,["headers"])):k("",!0)]))),256))],2)}}}),Hn=I(Wt,[["__scopeId","data-v-b933a997"]]),Qt={class:"content"},Jt={"aria-level":"2",class:"outline-title",id:"doc-outline-aria-label",role:"heading"},Yt=y({__name:"VPDocAsideOutline",setup(e){const{frontmatter:n,theme:t}=M(),s=Ln([]);Te(()=>{s.value=Qe(n.value.outline??t.value.outline)});const a=N(),d=N();return Gt(a,d),(m,h)=>(i(),u("nav",{"aria-labelledby":"doc-outline-aria-label",class:w(["VPDocAsideOutline",{"has-outline":s.value.length>0}]),ref_key:"container",ref:a},[o("div",Qt,[o("div",{class:"outline-marker",ref_key:"marker",ref:d},null,512),o("div",Jt,S(c(Nn)(c(t))),1),E(Hn,{headers:s.value,root:!0},null,8,["headers"])])],2))}}),Xt=I(Yt,[["__scopeId","data-v-a5bbad30"]]),Zt={class:"VPDocAsideCarbonAds"},es=y({__name:"VPDocAsideCarbonAds",props:{carbonAds:{}},setup(e){const n=()=>null;return(t,s)=>(i(),u("div",Zt,[E(c(n),{"carbon-ads":e.carbonAds},null,8,["carbon-ads"])]))}}),ns={class:"VPDocAside"},ts=y({__name:"VPDocAside",setup(e){const{theme:n}=M();return(t,s)=>(i(),u("div",ns,[v(t.$slots,"aside-top",{},void 0,!0),v(t.$slots,"aside-outline-before",{},void 0,!0),E(Xt),v(t.$slots,"aside-outline-after",{},void 0,!0),s[0]||(s[0]=o("div",{class:"spacer"},null,-1)),v(t.$slots,"aside-ads-before",{},void 0,!0),c(n).carbonAds?(i(),$(es,{key:0,"carbon-ads":c(n).carbonAds},null,8,["carbon-ads"])):k("",!0),v(t.$slots,"aside-ads-after",{},void 0,!0),v(t.$slots,"aside-bottom",{},void 0,!0)]))}}),ss=I(ts,[["__scopeId","data-v-3f215769"]]);function as(){const{theme:e,page:n}=M();return _(()=>{const{text:t="Edit this page",pattern:s=""}=e.value.editLink||{};let a;return typeof s=="function"?a=s(n.value):a=s.replace(/:path/g,n.value.filePath),{url:a,text:t}})}function os(){const{page:e,theme:n,frontmatter:t}=M();return _(()=>{var L,V,P,x,R,H,C,A;const s=Mn(n.value.sidebar,e.value.relativePath),a=Rt(s),d=is(a,F=>F.link.replace(/[?#].*$/,"")),m=d.findIndex(F=>re(e.value.relativePath,F.link)),h=((L=n.value.docFooter)==null?void 0:L.prev)===!1&&!t.value.prev||t.value.prev===!1,f=((V=n.value.docFooter)==null?void 0:V.next)===!1&&!t.value.next||t.value.next===!1;return{prev:h?void 0:{text:(typeof t.value.prev=="string"?t.value.prev:typeof t.value.prev=="object"?t.value.prev.text:void 0)??((P=d[m-1])==null?void 0:P.docFooterText)??((x=d[m-1])==null?void 0:x.text),link:(typeof t.value.prev=="object"?t.value.prev.link:void 0)??((R=d[m-1])==null?void 0:R.link)},next:f?void 0:{text:(typeof t.value.next=="string"?t.value.next:typeof t.value.next=="object"?t.value.next.text:void 0)??((H=d[m+1])==null?void 0:H.docFooterText)??((C=d[m+1])==null?void 0:C.text),link:(typeof t.value.next=="object"?t.value.next.link:void 0)??((A=d[m+1])==null?void 0:A.link)}}})}function is(e,n){const t=new Set;return e.filter(s=>{const a=n(s);return t.has(a)?!1:t.add(a)})}const ee=y({__name:"VPLink",props:{tag:{},href:{},noIcon:{type:Boolean},target:{},rel:{}},setup(e){const n=e,t=_(()=>n.tag??(n.href?"a":"span")),s=_(()=>n.href&&In.test(n.href)||n.target==="_blank");return(a,d)=>(i(),$(Z(t.value),{class:w(["VPLink",{link:e.href,"vp-external-link-icon":s.value,"no-icon":e.noIcon}]),href:e.href?c(We)(e.href):void 0,target:e.target??(s.value?"_blank":void 0),rel:e.rel??(s.value?"noreferrer":void 0)},{default:g(()=>[v(a.$slots,"default")]),_:3},8,["class","href","target","rel"]))}}),ls={class:"VPLastUpdated"},rs=["datetime"],cs=y({__name:"VPDocFooterLastUpdated",setup(e){const{theme:n,page:t,lang:s}=M(),a=_(()=>new Date(t.value.lastUpdated)),d=_(()=>a.value.toISOString()),m=N("");return te(()=>{Pe(()=>{var h,f,L;m.value=new Intl.DateTimeFormat((f=(h=n.value.lastUpdated)==null?void 0:h.formatOptions)!=null&&f.forceLocale?s.value:void 0,((L=n.value.lastUpdated)==null?void 0:L.formatOptions)??{dateStyle:"short",timeStyle:"short"}).format(a.value)})}),(h,f)=>{var L;return i(),u("p",ls,[Q(S(((L=c(n).lastUpdated)==null?void 0:L.text)||c(n).lastUpdatedText||"Last updated")+": ",1),o("time",{datetime:d.value},S(m.value),9,rs)])}}}),us=I(cs,[["__scopeId","data-v-e98dd255"]]),ds={key:0,class:"VPDocFooter"},ms={key:0,class:"edit-info"},vs={key:0,class:"edit-link"},hs={key:1,class:"last-updated"},fs={key:1,class:"prev-next","aria-labelledby":"doc-footer-aria-label"},ps={class:"pager"},gs=["innerHTML"],bs=["innerHTML"],ks={class:"pager"},_s=["innerHTML"],ys=["innerHTML"],$s=y({__name:"VPDocFooter",setup(e){const{theme:n,page:t,frontmatter:s}=M(),a=as(),d=os(),m=_(()=>n.value.editLink&&s.value.editLink!==!1),h=_(()=>t.value.lastUpdated),f=_(()=>m.value||h.value||d.value.prev||d.value.next);return(L,V)=>{var P,x,R,H;return f.value?(i(),u("footer",ds,[v(L.$slots,"doc-footer-before",{},void 0,!0),m.value||h.value?(i(),u("div",ms,[m.value?(i(),u("div",vs,[E(ee,{class:"edit-link-button",href:c(a).url,"no-icon":!0},{default:g(()=>[V[0]||(V[0]=o("span",{class:"vpi-square-pen edit-link-icon"},null,-1)),Q(" "+S(c(a).text),1)]),_:1},8,["href"])])):k("",!0),h.value?(i(),u("div",hs,[E(us)])):k("",!0)])):k("",!0),(P=c(d).prev)!=null&&P.link||(x=c(d).next)!=null&&x.link?(i(),u("nav",fs,[V[1]||(V[1]=o("span",{class:"visually-hidden",id:"doc-footer-aria-label"},"Pager",-1)),o("div",ps,[(R=c(d).prev)!=null&&R.link?(i(),$(ee,{key:0,class:"pager-link prev",href:c(d).prev.link},{default:g(()=>{var C;return[o("span",{class:"desc",innerHTML:((C=c(n).docFooter)==null?void 0:C.prev)||"Previous page"},null,8,gs),o("span",{class:"title",innerHTML:c(d).prev.text},null,8,bs)]}),_:1},8,["href"])):k("",!0)]),o("div",ks,[(H=c(d).next)!=null&&H.link?(i(),$(ee,{key:0,class:"pager-link next",href:c(d).next.link},{default:g(()=>{var C;return[o("span",{class:"desc",innerHTML:((C=c(n).docFooter)==null?void 0:C.next)||"Next page"},null,8,_s),o("span",{class:"title",innerHTML:c(d).next.text},null,8,ys)]}),_:1},8,["href"])):k("",!0)])])):k("",!0)])):k("",!0)}}}),Es=I($s,[["__scopeId","data-v-e257564d"]]),Ps={class:"container"},Ts={class:"aside-container"},Ss={class:"aside-content"},Ls={class:"content"},Is={class:"content-container"},ws={class:"main"},xs=y({__name:"VPDoc",setup(e){const{theme:n}=M(),t=Se(),{hasSidebar:s,hasAside:a,leftAside:d}=se(),m=_(()=>t.path.replace(/[./]+/g,"_").replace(/_html$/,""));return(h,f)=>{const L=le("Content");return i(),u("div",{class:w(["VPDoc",{"has-sidebar":c(s),"has-aside":c(a)}])},[v(h.$slots,"doc-top",{},void 0,!0),o("div",Ps,[c(a)?(i(),u("div",{key:0,class:w(["aside",{"left-aside":c(d)}])},[f[0]||(f[0]=o("div",{class:"aside-curtain"},null,-1)),o("div",Ts,[o("div",Ss,[E(ss,null,{"aside-top":g(()=>[v(h.$slots,"aside-top",{},void 0,!0)]),"aside-bottom":g(()=>[v(h.$slots,"aside-bottom",{},void 0,!0)]),"aside-outline-before":g(()=>[v(h.$slots,"aside-outline-before",{},void 0,!0)]),"aside-outline-after":g(()=>[v(h.$slots,"aside-outline-after",{},void 0,!0)]),"aside-ads-before":g(()=>[v(h.$slots,"aside-ads-before",{},void 0,!0)]),"aside-ads-after":g(()=>[v(h.$slots,"aside-ads-after",{},void 0,!0)]),_:3})])])],2)):k("",!0),o("div",Ls,[o("div",Is,[v(h.$slots,"doc-before",{},void 0,!0),o("main",ws,[E(L,{class:w(["vp-doc",[m.value,c(n).externalLinkIcon&&"external-link-icon-enabled"]])},null,8,["class"])]),E(Es,null,{"doc-footer-before":g(()=>[v(h.$slots,"doc-footer-before",{},void 0,!0)]),_:3}),v(h.$slots,"doc-after",{},void 0,!0)])])]),v(h.$slots,"doc-bottom",{},void 0,!0)],2)}}}),Vs=I(xs,[["__scopeId","data-v-39a288b8"]]),As=y({__name:"VPButton",props:{tag:{},size:{default:"medium"},theme:{default:"brand"},text:{},href:{},target:{},rel:{}},setup(e){const n=e,t=_(()=>n.href&&In.test(n.href)),s=_(()=>n.tag||(n.href?"a":"button"));return(a,d)=>(i(),$(Z(s.value),{class:w(["VPButton",[e.size,e.theme]]),href:e.href?c(We)(e.href):void 0,target:n.target??(t.value?"_blank":void 0),rel:n.rel??(t.value?"noreferrer":void 0)},{default:g(()=>[Q(S(e.text),1)]),_:1},8,["class","href","target","rel"]))}}),Cs=I(As,[["__scopeId","data-v-fa7799d5"]]),Ms=["src","alt"],Ns=y({inheritAttrs:!1,__name:"VPImage",props:{image:{},alt:{}},setup(e){return(n,t)=>{const s=le("VPImage",!0);return e.image?(i(),u(O,{key:0},[typeof e.image=="string"||"src"in e.image?(i(),u("img",ie({key:0,class:"VPImage"},typeof e.image=="string"?n.$attrs:{...e.image,...n.$attrs},{src:c(Ge)(typeof e.image=="string"?e.image:e.image.src),alt:e.alt??(typeof e.image=="string"?"":e.image.alt||"")}),null,16,Ms)):(i(),u(O,{key:1},[E(s,ie({class:"dark",image:e.image.dark,alt:e.image.alt},n.$attrs),null,16,["image","alt"]),E(s,ie({class:"light",image:e.image.light,alt:e.image.alt},n.$attrs),null,16,["image","alt"])],64))],64)):k("",!0)}}}),Ee=I(Ns,[["__scopeId","data-v-8426fc1a"]]),Hs={class:"container"},Rs={class:"main"},Os={class:"heading"},Bs=["innerHTML"],Ds=["innerHTML"],Us=["innerHTML"],Fs={key:0,class:"actions"},qs={key:0,class:"image"},Gs={class:"image-container"},js=y({__name:"VPHero",props:{name:{},text:{},tagline:{},image:{},actions:{}},setup(e){const n=Le("hero-image-slot-exists");return(t,s)=>(i(),u("div",{class:w(["VPHero",{"has-image":e.image||c(n)}])},[o("div",Hs,[o("div",Rs,[v(t.$slots,"home-hero-info-before",{},void 0,!0),v(t.$slots,"home-hero-info",{},()=>[o("h1",Os,[e.name?(i(),u("span",{key:0,innerHTML:e.name,class:"name clip"},null,8,Bs)):k("",!0),e.text?(i(),u("span",{key:1,innerHTML:e.text,class:"text"},null,8,Ds)):k("",!0)]),e.tagline?(i(),u("p",{key:0,innerHTML:e.tagline,class:"tagline"},null,8,Us)):k("",!0)],!0),v(t.$slots,"home-hero-info-after",{},void 0,!0),e.actions?(i(),u("div",Fs,[(i(!0),u(O,null,U(e.actions,a=>(i(),u("div",{key:a.link,class:"action"},[E(Cs,{tag:"a",size:"medium",theme:a.theme,text:a.text,href:a.link,target:a.target,rel:a.rel},null,8,["theme","text","href","target","rel"])]))),128))])):k("",!0),v(t.$slots,"home-hero-actions-after",{},void 0,!0)]),e.image||c(n)?(i(),u("div",qs,[o("div",Gs,[s[0]||(s[0]=o("div",{class:"image-bg"},null,-1)),v(t.$slots,"home-hero-image",{},()=>[e.image?(i(),$(Ee,{key:0,class:"image-src",image:e.image},null,8,["image"])):k("",!0)],!0)])])):k("",!0)])],2))}}),Ks=I(js,[["__scopeId","data-v-4f9c455b"]]),zs=y({__name:"VPHomeHero",setup(e){const{frontmatter:n}=M();return(t,s)=>c(n).hero?(i(),$(Ks,{key:0,class:"VPHomeHero",name:c(n).hero.name,text:c(n).hero.text,tagline:c(n).hero.tagline,image:c(n).hero.image,actions:c(n).hero.actions},{"home-hero-info-before":g(()=>[v(t.$slots,"home-hero-info-before")]),"home-hero-info":g(()=>[v(t.$slots,"home-hero-info")]),"home-hero-info-after":g(()=>[v(t.$slots,"home-hero-info-after")]),"home-hero-actions-after":g(()=>[v(t.$slots,"home-hero-actions-after")]),"home-hero-image":g(()=>[v(t.$slots,"home-hero-image")]),_:3},8,["name","text","tagline","image","actions"])):k("",!0)}}),Ws={class:"box"},Qs={key:0,class:"icon"},Js=["innerHTML"],Ys=["innerHTML"],Xs=["innerHTML"],Zs={key:4,class:"link-text"},ea={class:"link-text-value"},na=y({__name:"VPFeature",props:{icon:{},title:{},details:{},link:{},linkText:{},rel:{},target:{}},setup(e){return(n,t)=>(i(),$(ee,{class:"VPFeature",href:e.link,rel:e.rel,target:e.target,"no-icon":!0,tag:e.link?"a":"div"},{default:g(()=>[o("article",Ws,[typeof e.icon=="object"&&e.icon.wrap?(i(),u("div",Qs,[E(Ee,{image:e.icon,alt:e.icon.alt,height:e.icon.height||48,width:e.icon.width||48},null,8,["image","alt","height","width"])])):typeof e.icon=="object"?(i(),$(Ee,{key:1,image:e.icon,alt:e.icon.alt,height:e.icon.height||48,width:e.icon.width||48},null,8,["image","alt","height","width"])):e.icon?(i(),u("div",{key:2,class:"icon",innerHTML:e.icon},null,8,Js)):k("",!0),o("h2",{class:"title",innerHTML:e.title},null,8,Ys),e.details?(i(),u("p",{key:3,class:"details",innerHTML:e.details},null,8,Xs)):k("",!0),e.linkText?(i(),u("div",Zs,[o("p",ea,[Q(S(e.linkText)+" ",1),t[0]||(t[0]=o("span",{class:"vpi-arrow-right link-text-icon"},null,-1))])])):k("",!0)])]),_:1},8,["href","rel","target","tag"]))}}),ta=I(na,[["__scopeId","data-v-a3976bdc"]]),sa={key:0,class:"VPFeatures"},aa={class:"container"},oa={class:"items"},ia=y({__name:"VPFeatures",props:{features:{}},setup(e){const n=e,t=_(()=>{const s=n.features.length;if(s){if(s===2)return"grid-2";if(s===3)return"grid-3";if(s%3===0)return"grid-6";if(s>3)return"grid-4"}else return});return(s,a)=>e.features?(i(),u("div",sa,[o("div",aa,[o("div",oa,[(i(!0),u(O,null,U(e.features,d=>(i(),u("div",{key:d.title,class:w(["item",[t.value]])},[E(ta,{icon:d.icon,title:d.title,details:d.details,link:d.link,"link-text":d.linkText,rel:d.rel,target:d.target},null,8,["icon","title","details","link","link-text","rel","target"])],2))),128))])])])):k("",!0)}}),la=I(ia,[["__scopeId","data-v-a6181336"]]),ra=y({__name:"VPHomeFeatures",setup(e){const{frontmatter:n}=M();return(t,s)=>c(n).features?(i(),$(la,{key:0,class:"VPHomeFeatures",features:c(n).features},null,8,["features"])):k("",!0)}}),ca=y({__name:"VPHomeContent",setup(e){const{width:n}=vt({initialWidth:0,includeScrollbar:!1});return(t,s)=>(i(),u("div",{class:"vp-doc container",style:wn(c(n)?{"--vp-offset":`calc(50% - ${c(n)/2}px)`}:{})},[v(t.$slots,"default",{},void 0,!0)],4))}}),ua=I(ca,[["__scopeId","data-v-8e2d4988"]]),da=y({__name:"VPHome",setup(e){const{frontmatter:n,theme:t}=M();return(s,a)=>{const d=le("Content");return i(),u("div",{class:w(["VPHome",{"external-link-icon-enabled":c(t).externalLinkIcon}])},[v(s.$slots,"home-hero-before",{},void 0,!0),E(zs,null,{"home-hero-info-before":g(()=>[v(s.$slots,"home-hero-info-before",{},void 0,!0)]),"home-hero-info":g(()=>[v(s.$slots,"home-hero-info",{},void 0,!0)]),"home-hero-info-after":g(()=>[v(s.$slots,"home-hero-info-after",{},void 0,!0)]),"home-hero-actions-after":g(()=>[v(s.$slots,"home-hero-actions-after",{},void 0,!0)]),"home-hero-image":g(()=>[v(s.$slots,"home-hero-image",{},void 0,!0)]),_:3}),v(s.$slots,"home-hero-after",{},void 0,!0),v(s.$slots,"home-features-before",{},void 0,!0),E(ra),v(s.$slots,"home-features-after",{},void 0,!0),c(n).markdownStyles!==!1?(i(),$(ua,{key:0},{default:g(()=>[E(d)]),_:1})):(i(),$(d,{key:1}))],2)}}}),ma=I(da,[["__scopeId","data-v-8b561e3d"]]),va={},ha={class:"VPPage"};function fa(e,n){const t=le("Content");return i(),u("div",ha,[v(e.$slots,"page-top"),E(t),v(e.$slots,"page-bottom")])}const pa=I(va,[["render",fa]]),ga=y({__name:"VPContent",setup(e){const{page:n,frontmatter:t}=M(),{hasSidebar:s}=se();return(a,d)=>(i(),u("div",{class:w(["VPContent",{"has-sidebar":c(s),"is-home":c(t).layout==="home"}]),id:"VPContent"},[c(n).isNotFound?v(a.$slots,"not-found",{},()=>[E(Nt)],!0,0):c(t).layout==="page"?(i(),$(pa,{key:1},{"page-top":g(()=>[v(a.$slots,"page-top",{},void 0,!0)]),"page-bottom":g(()=>[v(a.$slots,"page-bottom",{},void 0,!0)]),_:3})):c(t).layout==="home"?(i(),$(ma,{key:2},{"home-hero-before":g(()=>[v(a.$slots,"home-hero-before",{},void 0,!0)]),"home-hero-info-before":g(()=>[v(a.$slots,"home-hero-info-before",{},void 0,!0)]),"home-hero-info":g(()=>[v(a.$slots,"home-hero-info",{},void 0,!0)]),"home-hero-info-after":g(()=>[v(a.$slots,"home-hero-info-after",{},void 0,!0)]),"home-hero-actions-after":g(()=>[v(a.$slots,"home-hero-actions-after",{},void 0,!0)]),"home-hero-image":g(()=>[v(a.$slots,"home-hero-image",{},void 0,!0)]),"home-hero-after":g(()=>[v(a.$slots,"home-hero-after",{},void 0,!0)]),"home-features-before":g(()=>[v(a.$slots,"home-features-before",{},void 0,!0)]),"home-features-after":g(()=>[v(a.$slots,"home-features-after",{},void 0,!0)]),_:3})):c(t).layout&&c(t).layout!=="doc"?(i(),$(Z(c(t).layout),{key:3})):(i(),$(Vs,{key:4},{"doc-top":g(()=>[v(a.$slots,"doc-top",{},void 0,!0)]),"doc-bottom":g(()=>[v(a.$slots,"doc-bottom",{},void 0,!0)]),"doc-footer-before":g(()=>[v(a.$slots,"doc-footer-before",{},void 0,!0)]),"doc-before":g(()=>[v(a.$slots,"doc-before",{},void 0,!0)]),"doc-after":g(()=>[v(a.$slots,"doc-after",{},void 0,!0)]),"aside-top":g(()=>[v(a.$slots,"aside-top",{},void 0,!0)]),"aside-outline-before":g(()=>[v(a.$slots,"aside-outline-before",{},void 0,!0)]),"aside-outline-after":g(()=>[v(a.$slots,"aside-outline-after",{},void 0,!0)]),"aside-ads-before":g(()=>[v(a.$slots,"aside-ads-before",{},void 0,!0)]),"aside-ads-after":g(()=>[v(a.$slots,"aside-ads-after",{},void 0,!0)]),"aside-bottom":g(()=>[v(a.$slots,"aside-bottom",{},void 0,!0)]),_:3}))],2))}}),ba=I(ga,[["__scopeId","data-v-1428d186"]]),ka={class:"container"},_a=["innerHTML"],ya=["innerHTML"],$a=y({__name:"VPFooter",setup(e){const{theme:n,frontmatter:t}=M(),{hasSidebar:s}=se();return(a,d)=>c(n).footer&&c(t).footer!==!1?(i(),u("footer",{key:0,class:w(["VPFooter",{"has-sidebar":c(s)}])},[o("div",ka,[c(n).footer.message?(i(),u("p",{key:0,class:"message",innerHTML:c(n).footer.message},null,8,_a)):k("",!0),c(n).footer.copyright?(i(),u("p",{key:1,class:"copyright",innerHTML:c(n).footer.copyright},null,8,ya)):k("",!0)])],2)):k("",!0)}}),Ea=I($a,[["__scopeId","data-v-e315a0ad"]]);function Pa(){const{theme:e,frontmatter:n}=M(),t=Ln([]),s=_(()=>t.value.length>0);return Te(()=>{t.value=Qe(n.value.outline??e.value.outline)}),{headers:t,hasLocalNav:s}}const Ta={class:"menu-text"},Sa={class:"header"},La={class:"outline"},Ia=y({__name:"VPLocalNavOutlineDropdown",props:{headers:{},navHeight:{}},setup(e){const n=e,{theme:t}=M(),s=N(!1),a=N(0),d=N(),m=N();function h(P){var x;(x=d.value)!=null&&x.contains(P.target)||(s.value=!1)}ne(s,P=>{if(P){document.addEventListener("click",h);return}document.removeEventListener("click",h)}),ht("Escape",()=>{s.value=!1}),Te(()=>{s.value=!1});function f(){s.value=!s.value,a.value=window.innerHeight+Math.min(window.scrollY-n.navHeight,0)}function L(P){P.target.classList.contains("outline-link")&&(m.value&&(m.value.style.transition="none"),ze(()=>{s.value=!1}))}function V(){s.value=!1,window.scrollTo({top:0,left:0,behavior:"smooth"})}return(P,x)=>(i(),u("div",{class:"VPLocalNavOutlineDropdown",style:wn({"--vp-vh":a.value+"px"}),ref_key:"main",ref:d},[e.headers.length>0?(i(),u("button",{key:0,onClick:f,class:w({open:s.value})},[o("span",Ta,S(c(Nn)(c(t))),1),x[0]||(x[0]=o("span",{class:"vpi-chevron-right icon"},null,-1))],2)):(i(),u("button",{key:1,onClick:V},S(c(t).returnToTopLabel||"Return to top"),1)),E(qe,{name:"flyout"},{default:g(()=>[s.value?(i(),u("div",{key:0,ref_key:"items",ref:m,class:"items",onClick:L},[o("div",Sa,[o("a",{class:"top-link",href:"#",onClick:V},S(c(t).returnToTopLabel||"Return to top"),1)]),o("div",La,[E(Hn,{headers:e.headers},null,8,["headers"])])],512)):k("",!0)]),_:1})],4))}}),wa=I(Ia,[["__scopeId","data-v-8a42e2b4"]]),xa={class:"container"},Va=["aria-expanded"],Aa={class:"menu-text"},Ca=y({__name:"VPLocalNav",props:{open:{type:Boolean}},emits:["open-menu"],setup(e){const{theme:n,frontmatter:t}=M(),{hasSidebar:s}=se(),{headers:a}=Pa(),{y:d}=xn(),m=N(0);te(()=>{m.value=parseInt(getComputedStyle(document.documentElement).getPropertyValue("--vp-nav-height"))}),Te(()=>{a.value=Qe(t.value.outline??n.value.outline)});const h=_(()=>a.value.length===0),f=_(()=>h.value&&!s.value),L=_(()=>({VPLocalNav:!0,"has-sidebar":s.value,empty:h.value,fixed:f.value}));return(V,P)=>c(t).layout!=="home"&&(!f.value||c(d)>=m.value)?(i(),u("div",{key:0,class:w(L.value)},[o("div",xa,[c(s)?(i(),u("button",{key:0,class:"menu","aria-expanded":e.open,"aria-controls":"VPSidebarNav",onClick:P[0]||(P[0]=x=>V.$emit("open-menu"))},[P[1]||(P[1]=o("span",{class:"vpi-align-left menu-icon"},null,-1)),o("span",Aa,S(c(n).sidebarMenuLabel||"Menu"),1)],8,Va)):k("",!0),E(wa,{headers:c(a),navHeight:m.value},null,8,["headers","navHeight"])])],2)):k("",!0)}}),Ma=I(Ca,[["__scopeId","data-v-a6f0e41e"]]);function Na(){const e=N(!1);function n(){e.value=!0,window.addEventListener("resize",a)}function t(){e.value=!1,window.removeEventListener("resize",a)}function s(){e.value?t():n()}function a(){window.outerWidth>=768&&t()}const d=Se();return ne(()=>d.path,t),{isScreenOpen:e,openScreen:n,closeScreen:t,toggleScreen:s}}const Ha={},Ra={class:"VPSwitch",type:"button",role:"switch"},Oa={class:"check"},Ba={key:0,class:"icon"};function Da(e,n){return i(),u("button",Ra,[o("span",Oa,[e.$slots.default?(i(),u("span",Ba,[v(e.$slots,"default",{},void 0,!0)])):k("",!0)])])}const Ua=I(Ha,[["render",Da],["__scopeId","data-v-1d5665e3"]]),Fa=y({__name:"VPSwitchAppearance",setup(e){const{isDark:n,theme:t}=M(),s=Le("toggle-appearance",()=>{n.value=!n.value}),a=N("");return Ke(()=>{a.value=n.value?t.value.lightModeSwitchTitle||"Switch to light theme":t.value.darkModeSwitchTitle||"Switch to dark theme"}),(d,m)=>(i(),$(Ua,{title:a.value,class:"VPSwitchAppearance","aria-checked":c(n),onClick:c(s)},{default:g(()=>[...m[0]||(m[0]=[o("span",{class:"vpi-sun sun"},null,-1),o("span",{class:"vpi-moon moon"},null,-1)])]),_:1},8,["title","aria-checked","onClick"]))}}),Je=I(Fa,[["__scopeId","data-v-5337faa4"]]),qa={key:0,class:"VPNavBarAppearance"},Ga=y({__name:"VPNavBarAppearance",setup(e){const{site:n}=M();return(t,s)=>c(n).appearance&&c(n).appearance!=="force-dark"&&c(n).appearance!=="force-auto"?(i(),u("div",qa,[E(Je)])):k("",!0)}}),ja=I(Ga,[["__scopeId","data-v-6c893767"]]),Ye=N();let Rn=!1,Re=0;function Ka(e){const n=N(!1);if(Ie){!Rn&&za(),Re++;const t=ne(Ye,s=>{var a,d,m;s===e.el.value||(a=e.el.value)!=null&&a.contains(s)?(n.value=!0,(d=e.onFocus)==null||d.call(e)):(n.value=!1,(m=e.onBlur)==null||m.call(e))});je(()=>{t(),Re--,Re||Wa()})}return ft(n)}function za(){document.addEventListener("focusin",On),Rn=!0,Ye.value=document.activeElement}function Wa(){document.removeEventListener("focusin",On)}function On(){Ye.value=document.activeElement}const Qa={class:"VPMenuLink"},Ja=["innerHTML"],Ya=y({__name:"VPMenuLink",props:{item:{}},setup(e){const{page:n}=M();return(t,s)=>(i(),u("div",Qa,[E(ee,{class:w({active:c(re)(c(n).relativePath,e.item.activeMatch||e.item.link,!!e.item.activeMatch)}),href:e.item.link,target:e.item.target,rel:e.item.rel,"no-icon":e.item.noIcon},{default:g(()=>[o("span",{innerHTML:e.item.text},null,8,Ja)]),_:1},8,["class","href","target","rel","no-icon"])]))}}),we=I(Ya,[["__scopeId","data-v-35975db6"]]),Xa={class:"VPMenuGroup"},Za={key:0,class:"title"},eo=y({__name:"VPMenuGroup",props:{text:{},items:{}},setup(e){return(n,t)=>(i(),u("div",Xa,[e.text?(i(),u("p",Za,S(e.text),1)):k("",!0),(i(!0),u(O,null,U(e.items,s=>(i(),u(O,null,["link"in s?(i(),$(we,{key:0,item:s},null,8,["item"])):k("",!0)],64))),256))]))}}),no=I(eo,[["__scopeId","data-v-69e747b5"]]),to={class:"VPMenu"},so={key:0,class:"items"},ao=y({__name:"VPMenu",props:{items:{}},setup(e){return(n,t)=>(i(),u("div",to,[e.items?(i(),u("div",so,[(i(!0),u(O,null,U(e.items,s=>(i(),u(O,{key:JSON.stringify(s)},["link"in s?(i(),$(we,{key:0,item:s},null,8,["item"])):"component"in s?(i(),$(Z(s.component),ie({key:1,ref_for:!0},s.props),null,16)):(i(),$(no,{key:2,text:s.text,items:s.items},null,8,["text","items"]))],64))),128))])):k("",!0),v(n.$slots,"default",{},void 0,!0)]))}}),oo=I(ao,[["__scopeId","data-v-b98bc113"]]),io=["aria-expanded","aria-label"],lo={key:0,class:"text"},ro=["innerHTML"],co={key:1,class:"vpi-more-horizontal icon"},uo={class:"menu"},mo=y({__name:"VPFlyout",props:{icon:{},button:{},label:{},items:{}},setup(e){const n=N(!1),t=N();Ka({el:t,onBlur:s});function s(){n.value=!1}return(a,d)=>(i(),u("div",{class:"VPFlyout",ref_key:"el",ref:t,onMouseenter:d[1]||(d[1]=m=>n.value=!0),onMouseleave:d[2]||(d[2]=m=>n.value=!1)},[o("button",{type:"button",class:"button","aria-haspopup":"true","aria-expanded":n.value,"aria-label":e.label,onClick:d[0]||(d[0]=m=>n.value=!n.value)},[e.button||e.icon?(i(),u("span",lo,[e.icon?(i(),u("span",{key:0,class:w([e.icon,"option-icon"])},null,2)):k("",!0),e.button?(i(),u("span",{key:1,innerHTML:e.button},null,8,ro)):k("",!0),d[3]||(d[3]=o("span",{class:"vpi-chevron-down text-icon"},null,-1))])):(i(),u("span",co))],8,io),o("div",uo,[E(oo,{items:e.items},{default:g(()=>[v(a.$slots,"default",{},void 0,!0)]),_:3},8,["items"])])],544))}}),Xe=I(mo,[["__scopeId","data-v-cf11d7a2"]]),vo=["href","aria-label","innerHTML"],ho=y({__name:"VPSocialLink",props:{icon:{},link:{},ariaLabel:{}},setup(e){const n=e,t=N();te(async()=>{var d;await ze();const a=(d=t.value)==null?void 0:d.children[0];a instanceof HTMLElement&&a.className.startsWith("vpi-social-")&&(getComputedStyle(a).maskImage||getComputedStyle(a).webkitMaskImage)==="none"&&a.style.setProperty("--icon",`url('https://api.iconify.design/simple-icons/${n.icon}.svg')`)});const s=_(()=>typeof n.icon=="object"?n.icon.svg:`<span class="vpi-social-${n.icon}"></span>`);return(a,d)=>(i(),u("a",{ref_key:"el",ref:t,class:"VPSocialLink no-icon",href:e.link,"aria-label":e.ariaLabel??(typeof e.icon=="string"?e.icon:""),target:"_blank",rel:"noopener",innerHTML:s.value},null,8,vo))}}),fo=I(ho,[["__scopeId","data-v-bd121fe5"]]),po={class:"VPSocialLinks"},go=y({__name:"VPSocialLinks",props:{links:{}},setup(e){return(n,t)=>(i(),u("div",po,[(i(!0),u(O,null,U(e.links,({link:s,icon:a,ariaLabel:d})=>(i(),$(fo,{key:s,icon:a,link:s,ariaLabel:d},null,8,["icon","link","ariaLabel"]))),128))]))}}),Ze=I(go,[["__scopeId","data-v-7bc22406"]]),bo={key:0,class:"group translations"},ko={class:"trans-title"},_o={key:1,class:"group"},yo={class:"item appearance"},$o={class:"label"},Eo={class:"appearance-action"},Po={key:2,class:"group"},To={class:"item social-links"},So=y({__name:"VPNavBarExtra",setup(e){const{site:n,theme:t}=M(),{localeLinks:s,currentLang:a}=he({correspondingLink:!0}),d=_(()=>s.value.length&&a.value.label||n.value.appearance||t.value.socialLinks);return(m,h)=>d.value?(i(),$(Xe,{key:0,class:"VPNavBarExtra",label:"extra navigation"},{default:g(()=>[c(s).length&&c(a).label?(i(),u("div",bo,[o("p",ko,S(c(a).label),1),(i(!0),u(O,null,U(c(s),f=>(i(),$(we,{key:f.link,item:f},null,8,["item"]))),128))])):k("",!0),c(n).appearance&&c(n).appearance!=="force-dark"&&c(n).appearance!=="force-auto"?(i(),u("div",_o,[o("div",yo,[o("p",$o,S(c(t).darkModeSwitchLabel||"Appearance"),1),o("div",Eo,[E(Je)])])])):k("",!0),c(t).socialLinks?(i(),u("div",Po,[o("div",To,[E(Ze,{class:"social-links-list",links:c(t).socialLinks},null,8,["links"])])])):k("",!0)]),_:1})):k("",!0)}}),Lo=I(So,[["__scopeId","data-v-bb2aa2f0"]]),Io=["aria-expanded"],wo=y({__name:"VPNavBarHamburger",props:{active:{type:Boolean}},emits:["click"],setup(e){return(n,t)=>(i(),u("button",{type:"button",class:w(["VPNavBarHamburger",{active:e.active}]),"aria-label":"mobile navigation","aria-expanded":e.active,"aria-controls":"VPNavScreen",onClick:t[0]||(t[0]=s=>n.$emit("click"))},[...t[1]||(t[1]=[o("span",{class:"container"},[o("span",{class:"top"}),o("span",{class:"middle"}),o("span",{class:"bottom"})],-1)])],10,Io))}}),xo=I(wo,[["__scopeId","data-v-e5dd9c1c"]]),Vo=["innerHTML"],Ao=y({__name:"VPNavBarMenuLink",props:{item:{}},setup(e){const{page:n}=M();return(t,s)=>(i(),$(ee,{class:w({VPNavBarMenuLink:!0,active:c(re)(c(n).relativePath,e.item.activeMatch||e.item.link,!!e.item.activeMatch)}),href:e.item.link,target:e.item.target,rel:e.item.rel,"no-icon":e.item.noIcon,tabindex:"0"},{default:g(()=>[o("span",{innerHTML:e.item.text},null,8,Vo)]),_:1},8,["class","href","target","rel","no-icon"]))}}),Co=I(Ao,[["__scopeId","data-v-e56f3d57"]]),Mo=y({__name:"VPNavBarMenuGroup",props:{item:{}},setup(e){const n=e,{page:t}=M(),s=d=>"component"in d?!1:"link"in d?re(t.value.relativePath,d.link,!!n.item.activeMatch):d.items.some(s),a=_(()=>s(n.item));return(d,m)=>(i(),$(Xe,{class:w({VPNavBarMenuGroup:!0,active:c(re)(c(t).relativePath,e.item.activeMatch,!!e.item.activeMatch)||a.value}),button:e.item.text,items:e.item.items},null,8,["class","button","items"]))}}),No={key:0,"aria-labelledby":"main-nav-aria-label",class:"VPNavBarMenu"},Ho=y({__name:"VPNavBarMenu",setup(e){const{theme:n}=M();return(t,s)=>c(n).nav?(i(),u("nav",No,[s[0]||(s[0]=o("span",{id:"main-nav-aria-label",class:"visually-hidden"}," Main Navigation ",-1)),(i(!0),u(O,null,U(c(n).nav,a=>(i(),u(O,{key:JSON.stringify(a)},["link"in a?(i(),$(Co,{key:0,item:a},null,8,["item"])):"component"in a?(i(),$(Z(a.component),ie({key:1,ref_for:!0},a.props),null,16)):(i(),$(Mo,{key:2,item:a},null,8,["item"]))],64))),128))])):k("",!0)}}),Ro=I(Ho,[["__scopeId","data-v-dc692963"]]);function Oo(e){const{localeIndex:n,theme:t}=M();function s(a){var H,C,A;const d=a.split("."),m=(H=t.value.search)==null?void 0:H.options,h=m&&typeof m=="object",f=h&&((A=(C=m.locales)==null?void 0:C[n.value])==null?void 0:A.translations)||null,L=h&&m.translations||null;let V=f,P=L,x=e;const R=d.pop();for(const F of d){let K=null;const B=x==null?void 0:x[F];B&&(K=x=B);const j=P==null?void 0:P[F];j&&(K=P=j);const z=V==null?void 0:V[F];z&&(K=V=z),B||(x=K),j||(P=K),z||(V=K)}return(V==null?void 0:V[R])??(P==null?void 0:P[R])??(x==null?void 0:x[R])??""}return s}const Bo=["aria-label"],Do={class:"DocSearch-Button-Container"},Uo={class:"DocSearch-Button-Placeholder"},Tn=y({__name:"VPNavBarSearchButton",setup(e){const t=Oo({button:{buttonText:"Search",buttonAriaLabel:"Search"}});return(s,a)=>(i(),u("button",{type:"button",class:"DocSearch DocSearch-Button","aria-label":c(t)("button.buttonAriaLabel")},[o("span",Do,[a[0]||(a[0]=o("span",{class:"vp-icon DocSearch-Search-Icon"},null,-1)),o("span",Uo,S(c(t)("button.buttonText")),1)]),a[1]||(a[1]=o("span",{class:"DocSearch-Button-Keys"},[o("kbd",{class:"DocSearch-Button-Key"}),o("kbd",{class:"DocSearch-Button-Key"},"K")],-1))],8,Bo))}}),Fo={class:"VPNavBarSearch"},qo={id:"local-search"},Go={key:1,id:"docsearch"},jo=y({__name:"VPNavBarSearch",setup(e){const n=()=>null,t=()=>null,{theme:s}=M(),a=N(!1),d=N(!1);te(()=>{});function m(){a.value||(a.value=!0,setTimeout(h,16))}function h(){const V=new Event("keydown");V.key="k",V.metaKey=!0,window.dispatchEvent(V),setTimeout(()=>{document.querySelector(".DocSearch-Modal")||h()},16)}const f=N(!1),L="";return(V,P)=>{var x;return i(),u("div",Fo,[c(L)==="local"?(i(),u(O,{key:0},[f.value?(i(),$(c(n),{key:0,onClose:P[0]||(P[0]=R=>f.value=!1)})):k("",!0),o("div",qo,[E(Tn,{onClick:P[1]||(P[1]=R=>f.value=!0)})])],64)):c(L)==="algolia"?(i(),u(O,{key:1},[a.value?(i(),$(c(t),{key:0,algolia:((x=c(s).search)==null?void 0:x.options)??c(s).algolia,onVnodeBeforeMount:P[2]||(P[2]=R=>d.value=!0)},null,8,["algolia"])):k("",!0),d.value?k("",!0):(i(),u("div",Go,[E(Tn,{onClick:m})]))],64)):k("",!0)])}}}),Ko=y({__name:"VPNavBarSocialLinks",setup(e){const{theme:n}=M();return(t,s)=>c(n).socialLinks?(i(),$(Ze,{key:0,class:"VPNavBarSocialLinks",links:c(n).socialLinks},null,8,["links"])):k("",!0)}}),zo=I(Ko,[["__scopeId","data-v-0394ad82"]]),Wo=["href","rel","target"],Qo=["innerHTML"],Jo={key:2},Yo=y({__name:"VPNavBarTitle",setup(e){const{site:n,theme:t}=M(),{hasSidebar:s}=se(),{currentLang:a}=he(),d=_(()=>{var f;return typeof t.value.logoLink=="string"?t.value.logoLink:(f=t.value.logoLink)==null?void 0:f.link}),m=_(()=>{var f;return typeof t.value.logoLink=="string"||(f=t.value.logoLink)==null?void 0:f.rel}),h=_(()=>{var f;return typeof t.value.logoLink=="string"||(f=t.value.logoLink)==null?void 0:f.target});return(f,L)=>(i(),u("div",{class:w(["VPNavBarTitle",{"has-sidebar":c(s)}])},[o("a",{class:"title",href:d.value??c(We)(c(a).link),rel:m.value,target:h.value},[v(f.$slots,"nav-bar-title-before",{},void 0,!0),c(t).logo?(i(),$(Ee,{key:0,class:"logo",image:c(t).logo},null,8,["image"])):k("",!0),c(t).siteTitle?(i(),u("span",{key:1,innerHTML:c(t).siteTitle},null,8,Qo)):c(t).siteTitle===void 0?(i(),u("span",Jo,S(c(n).title),1)):k("",!0),v(f.$slots,"nav-bar-title-after",{},void 0,!0)],8,Wo)],2))}}),Xo=I(Yo,[["__scopeId","data-v-1168a8e4"]]),Zo={class:"items"},ei={class:"title"},ni=y({__name:"VPNavBarTranslations",setup(e){const{theme:n}=M(),{localeLinks:t,currentLang:s}=he({correspondingLink:!0});return(a,d)=>c(t).length&&c(s).label?(i(),$(Xe,{key:0,class:"VPNavBarTranslations",icon:"vpi-languages",label:c(n).langMenuLabel||"Change language"},{default:g(()=>[o("div",Zo,[o("p",ei,S(c(s).label),1),(i(!0),u(O,null,U(c(t),m=>(i(),$(we,{key:m.link,item:m},null,8,["item"]))),128))])]),_:1},8,["label"])):k("",!0)}}),ti=I(ni,[["__scopeId","data-v-88af2de4"]]),si={class:"wrapper"},ai={class:"container"},oi={class:"title"},ii={class:"content"},li={class:"content-body"},ri=y({__name:"VPNavBar",props:{isScreenOpen:{type:Boolean}},emits:["toggle-screen"],setup(e){const n=e,{y:t}=xn(),{hasSidebar:s}=se(),{frontmatter:a}=M(),d=N({});return Ke(()=>{d.value={"has-sidebar":s.value,home:a.value.layout==="home",top:t.value===0,"screen-open":n.isScreenOpen}}),(m,h)=>(i(),u("div",{class:w(["VPNavBar",d.value])},[o("div",si,[o("div",ai,[o("div",oi,[E(Xo,null,{"nav-bar-title-before":g(()=>[v(m.$slots,"nav-bar-title-before",{},void 0,!0)]),"nav-bar-title-after":g(()=>[v(m.$slots,"nav-bar-title-after",{},void 0,!0)]),_:3})]),o("div",ii,[o("div",li,[v(m.$slots,"nav-bar-content-before",{},void 0,!0),E(jo,{class:"search"}),E(Ro,{class:"menu"}),E(ti,{class:"translations"}),E(ja,{class:"appearance"}),E(zo,{class:"social-links"}),E(Lo,{class:"extra"}),v(m.$slots,"nav-bar-content-after",{},void 0,!0),E(xo,{class:"hamburger",active:e.isScreenOpen,onClick:h[0]||(h[0]=f=>m.$emit("toggle-screen"))},null,8,["active"])])])])]),h[1]||(h[1]=o("div",{class:"divider"},[o("div",{class:"divider-line"})],-1))],2))}}),ci=I(ri,[["__scopeId","data-v-6aa21345"]]),ui={key:0,class:"VPNavScreenAppearance"},di={class:"text"},mi=y({__name:"VPNavScreenAppearance",setup(e){const{site:n,theme:t}=M();return(s,a)=>c(n).appearance&&c(n).appearance!=="force-dark"&&c(n).appearance!=="force-auto"?(i(),u("div",ui,[o("p",di,S(c(t).darkModeSwitchLabel||"Appearance"),1),E(Je)])):k("",!0)}}),vi=I(mi,[["__scopeId","data-v-b44890b2"]]),hi=["innerHTML"],fi=y({__name:"VPNavScreenMenuLink",props:{item:{}},setup(e){const n=Le("close-screen");return(t,s)=>(i(),$(ee,{class:"VPNavScreenMenuLink",href:e.item.link,target:e.item.target,rel:e.item.rel,"no-icon":e.item.noIcon,onClick:c(n)},{default:g(()=>[o("span",{innerHTML:e.item.text},null,8,hi)]),_:1},8,["href","target","rel","no-icon","onClick"]))}}),pi=I(fi,[["__scopeId","data-v-df37e6dd"]]),gi=["innerHTML"],bi=y({__name:"VPNavScreenMenuGroupLink",props:{item:{}},setup(e){const n=Le("close-screen");return(t,s)=>(i(),$(ee,{class:"VPNavScreenMenuGroupLink",href:e.item.link,target:e.item.target,rel:e.item.rel,"no-icon":e.item.noIcon,onClick:c(n)},{default:g(()=>[o("span",{innerHTML:e.item.text},null,8,gi)]),_:1},8,["href","target","rel","no-icon","onClick"]))}}),Bn=I(bi,[["__scopeId","data-v-3e9c20e4"]]),ki={class:"VPNavScreenMenuGroupSection"},_i={key:0,class:"title"},yi=y({__name:"VPNavScreenMenuGroupSection",props:{text:{},items:{}},setup(e){return(n,t)=>(i(),u("div",ki,[e.text?(i(),u("p",_i,S(e.text),1)):k("",!0),(i(!0),u(O,null,U(e.items,s=>(i(),$(Bn,{key:s.text,item:s},null,8,["item"]))),128))]))}}),$i=I(yi,[["__scopeId","data-v-8133b170"]]),Ei=["aria-controls","aria-expanded"],Pi=["innerHTML"],Ti=["id"],Si={key:0,class:"item"},Li={key:1,class:"item"},Ii={key:2,class:"group"},wi=y({__name:"VPNavScreenMenuGroup",props:{text:{},items:{}},setup(e){const n=e,t=N(!1),s=_(()=>`NavScreenGroup-${n.text.replace(" ","-").toLowerCase()}`);function a(){t.value=!t.value}return(d,m)=>(i(),u("div",{class:w(["VPNavScreenMenuGroup",{open:t.value}])},[o("button",{class:"button","aria-controls":s.value,"aria-expanded":t.value,onClick:a},[o("span",{class:"button-text",innerHTML:e.text},null,8,Pi),m[0]||(m[0]=o("span",{class:"vpi-plus button-icon"},null,-1))],8,Ei),o("div",{id:s.value,class:"items"},[(i(!0),u(O,null,U(e.items,h=>(i(),u(O,{key:JSON.stringify(h)},["link"in h?(i(),u("div",Si,[E(Bn,{item:h},null,8,["item"])])):"component"in h?(i(),u("div",Li,[(i(),$(Z(h.component),ie({ref_for:!0},h.props,{"screen-menu":""}),null,16))])):(i(),u("div",Ii,[E($i,{text:h.text,items:h.items},null,8,["text","items"])]))],64))),128))],8,Ti)],2))}}),xi=I(wi,[["__scopeId","data-v-b9ab8c58"]]),Vi={key:0,class:"VPNavScreenMenu"},Ai=y({__name:"VPNavScreenMenu",setup(e){const{theme:n}=M();return(t,s)=>c(n).nav?(i(),u("nav",Vi,[(i(!0),u(O,null,U(c(n).nav,a=>(i(),u(O,{key:JSON.stringify(a)},["link"in a?(i(),$(pi,{key:0,item:a},null,8,["item"])):"component"in a?(i(),$(Z(a.component),ie({key:1,ref_for:!0},a.props,{"screen-menu":""}),null,16)):(i(),$(xi,{key:2,text:a.text||"",items:a.items},null,8,["text","items"]))],64))),128))])):k("",!0)}}),Ci=y({__name:"VPNavScreenSocialLinks",setup(e){const{theme:n}=M();return(t,s)=>c(n).socialLinks?(i(),$(Ze,{key:0,class:"VPNavScreenSocialLinks",links:c(n).socialLinks},null,8,["links"])):k("",!0)}}),Mi={class:"list"},Ni=y({__name:"VPNavScreenTranslations",setup(e){const{localeLinks:n,currentLang:t}=he({correspondingLink:!0}),s=N(!1);function a(){s.value=!s.value}return(d,m)=>c(n).length&&c(t).label?(i(),u("div",{key:0,class:w(["VPNavScreenTranslations",{open:s.value}])},[o("button",{class:"title",onClick:a},[m[0]||(m[0]=o("span",{class:"vpi-languages icon lang"},null,-1)),Q(" "+S(c(t).label)+" ",1),m[1]||(m[1]=o("span",{class:"vpi-chevron-down icon chevron"},null,-1))]),o("ul",Mi,[(i(!0),u(O,null,U(c(n),h=>(i(),u("li",{key:h.link,class:"item"},[E(ee,{class:"link",href:h.link},{default:g(()=>[Q(S(h.text),1)]),_:2},1032,["href"])]))),128))])],2)):k("",!0)}}),Hi=I(Ni,[["__scopeId","data-v-858fe1a4"]]),Ri={class:"container"},Oi=y({__name:"VPNavScreen",props:{open:{type:Boolean}},setup(e){const n=N(null),t=Vn(Ie?document.body:null);return(s,a)=>(i(),$(qe,{name:"fade",onEnter:a[0]||(a[0]=d=>t.value=!0),onAfterLeave:a[1]||(a[1]=d=>t.value=!1)},{default:g(()=>[e.open?(i(),u("div",{key:0,class:"VPNavScreen",ref_key:"screen",ref:n,id:"VPNavScreen"},[o("div",Ri,[v(s.$slots,"nav-screen-content-before",{},void 0,!0),E(Ai,{class:"menu"}),E(Hi,{class:"translations"}),E(vi,{class:"appearance"}),E(Ci,{class:"social-links"}),v(s.$slots,"nav-screen-content-after",{},void 0,!0)])],512)):k("",!0)]),_:3}))}}),Bi=I(Oi,[["__scopeId","data-v-f2779853"]]),Di={key:0,class:"VPNav"},Ui=y({__name:"VPNav",setup(e){const{isScreenOpen:n,closeScreen:t,toggleScreen:s}=Na(),{frontmatter:a}=M(),d=_(()=>a.value.navbar!==!1);return An("close-screen",t),Pe(()=>{Ie&&document.documentElement.classList.toggle("hide-nav",!d.value)}),(m,h)=>d.value?(i(),u("header",Di,[E(ci,{"is-screen-open":c(n),onToggleScreen:c(s)},{"nav-bar-title-before":g(()=>[v(m.$slots,"nav-bar-title-before",{},void 0,!0)]),"nav-bar-title-after":g(()=>[v(m.$slots,"nav-bar-title-after",{},void 0,!0)]),"nav-bar-content-before":g(()=>[v(m.$slots,"nav-bar-content-before",{},void 0,!0)]),"nav-bar-content-after":g(()=>[v(m.$slots,"nav-bar-content-after",{},void 0,!0)]),_:3},8,["is-screen-open","onToggleScreen"]),E(Bi,{open:c(n)},{"nav-screen-content-before":g(()=>[v(m.$slots,"nav-screen-content-before",{},void 0,!0)]),"nav-screen-content-after":g(()=>[v(m.$slots,"nav-screen-content-after",{},void 0,!0)]),_:3},8,["open"])])):k("",!0)}}),Fi=I(Ui,[["__scopeId","data-v-ae24b3ad"]]),qi=["role","tabindex"],Gi={key:1,class:"items"},ji=y({__name:"VPSidebarItem",props:{item:{},depth:{}},setup(e){const n=e,{collapsed:t,collapsible:s,isLink:a,isActiveLink:d,hasActiveLink:m,hasChildren:h,toggle:f}=Bt(_(()=>n.item)),L=_(()=>h.value?"section":"div"),V=_(()=>a.value?"a":"div"),P=_(()=>h.value?n.depth+2===7?"p":`h${n.depth+2}`:"p"),x=_(()=>a.value?void 0:"button"),R=_(()=>[[`level-${n.depth}`],{collapsible:s.value},{collapsed:t.value},{"is-link":a.value},{"is-active":d.value},{"has-active":m.value}]);function H(A){"key"in A&&A.key!=="Enter"||!n.item.link&&f()}function C(){n.item.link&&f()}return(A,F)=>{const K=le("VPSidebarItem",!0);return i(),$(Z(L.value),{class:w(["VPSidebarItem",R.value])},{default:g(()=>[e.item.text?(i(),u("div",ie({key:0,class:"item",role:x.value},pt(e.item.items?{click:H,keydown:H}:{},!0),{tabindex:e.item.items&&0}),[F[1]||(F[1]=o("div",{class:"indicator"},null,-1)),e.item.link?(i(),$(ee,{key:0,tag:V.value,class:"link",href:e.item.link,rel:e.item.rel,target:e.item.target},{default:g(()=>[(i(),$(Z(P.value),{class:"text",innerHTML:e.item.text},null,8,["innerHTML"]))]),_:1},8,["tag","href","rel","target"])):(i(),$(Z(P.value),{key:1,class:"text",innerHTML:e.item.text},null,8,["innerHTML"])),e.item.collapsed!=null&&e.item.items&&e.item.items.length?(i(),u("div",{key:2,class:"caret",role:"button","aria-label":"toggle section",onClick:C,onKeydown:gt(C,["enter"]),tabindex:"0"},[...F[0]||(F[0]=[o("span",{class:"vpi-chevron-right caret-icon"},null,-1)])],32)):k("",!0)],16,qi)):k("",!0),e.item.items&&e.item.items.length?(i(),u("div",Gi,[e.depth<5?(i(!0),u(O,{key:0},U(e.item.items,B=>(i(),$(K,{key:B.text,item:B,depth:e.depth+1},null,8,["item","depth"]))),128)):k("",!0)])):k("",!0)]),_:1},8,["class"])}}}),Ki=I(ji,[["__scopeId","data-v-b3fd67f8"]]),zi=y({__name:"VPSidebarGroup",props:{items:{}},setup(e){const n=N(!0);let t=null;return te(()=>{t=setTimeout(()=>{t=null,n.value=!1},300)}),Cn(()=>{t!=null&&(clearTimeout(t),t=null)}),(s,a)=>(i(!0),u(O,null,U(e.items,d=>(i(),u("div",{key:d.text,class:w(["group",{"no-transition":n.value}])},[E(Ki,{item:d,depth:0},null,8,["item"])],2))),128))}}),Wi=I(zi,[["__scopeId","data-v-c40bc020"]]),Qi={class:"nav",id:"VPSidebarNav","aria-labelledby":"sidebar-aria-label",tabindex:"-1"},Ji=y({__name:"VPSidebar",props:{open:{type:Boolean}},setup(e){const{sidebarGroups:n,hasSidebar:t}=se(),s=e,a=N(null),d=Vn(Ie?document.body:null);ne([s,a],()=>{var h;s.open?(d.value=!0,(h=a.value)==null||h.focus()):d.value=!1},{immediate:!0,flush:"post"});const m=N(0);return ne(n,()=>{m.value+=1},{deep:!0}),(h,f)=>c(t)?(i(),u("aside",{key:0,class:w(["VPSidebar",{open:e.open}]),ref_key:"navEl",ref:a,onClick:f[0]||(f[0]=bt(()=>{},["stop"]))},[f[2]||(f[2]=o("div",{class:"curtain"},null,-1)),o("nav",Qi,[f[1]||(f[1]=o("span",{class:"visually-hidden",id:"sidebar-aria-label"}," Sidebar Navigation ",-1)),v(h.$slots,"sidebar-nav-before",{},void 0,!0),(i(),$(Wi,{items:c(n),key:m.value},null,8,["items"])),v(h.$slots,"sidebar-nav-after",{},void 0,!0)])],2)):k("",!0)}}),Yi=I(Ji,[["__scopeId","data-v-319d5ca6"]]),Xi=y({__name:"VPSkipLink",setup(e){const{theme:n}=M(),t=Se(),s=N();ne(()=>t.path,()=>s.value.focus());function a({target:d}){const m=document.getElementById(decodeURIComponent(d.hash).slice(1));if(m){const h=()=>{m.removeAttribute("tabindex"),m.removeEventListener("blur",h)};m.setAttribute("tabindex","-1"),m.addEventListener("blur",h),m.focus(),window.scrollTo(0,0)}}return(d,m)=>(i(),u(O,null,[o("span",{ref_key:"backToTop",ref:s,tabindex:"-1"},null,512),o("a",{href:"#VPContent",class:"VPSkipLink visually-hidden",onClick:a},S(c(n).skipToContentLabel||"Skip to content"),1)],64))}}),Zi=I(Xi,[["__scopeId","data-v-0b0ada53"]]),el=y({__name:"Layout",setup(e){const{isOpen:n,open:t,close:s}=se(),a=Se();ne(()=>a.path,s),Ot(n,s);const{frontmatter:d}=M(),m=kt(),h=_(()=>!!m["home-hero-image"]);return An("hero-image-slot-exists",h),(f,L)=>{const V=le("Content");return c(d).layout!==!1?(i(),u("div",{key:0,class:w(["Layout",c(d).pageClass])},[v(f.$slots,"layout-top",{},void 0,!0),E(Zi),E(Tt,{class:"backdrop",show:c(n),onClick:c(s)},null,8,["show","onClick"]),E(Fi,null,{"nav-bar-title-before":g(()=>[v(f.$slots,"nav-bar-title-before",{},void 0,!0)]),"nav-bar-title-after":g(()=>[v(f.$slots,"nav-bar-title-after",{},void 0,!0)]),"nav-bar-content-before":g(()=>[v(f.$slots,"nav-bar-content-before",{},void 0,!0)]),"nav-bar-content-after":g(()=>[v(f.$slots,"nav-bar-content-after",{},void 0,!0)]),"nav-screen-content-before":g(()=>[v(f.$slots,"nav-screen-content-before",{},void 0,!0)]),"nav-screen-content-after":g(()=>[v(f.$slots,"nav-screen-content-after",{},void 0,!0)]),_:3}),E(Ma,{open:c(n),onOpenMenu:c(t)},null,8,["open","onOpenMenu"]),E(Yi,{open:c(n)},{"sidebar-nav-before":g(()=>[v(f.$slots,"sidebar-nav-before",{},void 0,!0)]),"sidebar-nav-after":g(()=>[v(f.$slots,"sidebar-nav-after",{},void 0,!0)]),_:3},8,["open"]),E(ba,null,{"page-top":g(()=>[v(f.$slots,"page-top",{},void 0,!0)]),"page-bottom":g(()=>[v(f.$slots,"page-bottom",{},void 0,!0)]),"not-found":g(()=>[v(f.$slots,"not-found",{},void 0,!0)]),"home-hero-before":g(()=>[v(f.$slots,"home-hero-before",{},void 0,!0)]),"home-hero-info-before":g(()=>[v(f.$slots,"home-hero-info-before",{},void 0,!0)]),"home-hero-info":g(()=>[v(f.$slots,"home-hero-info",{},void 0,!0)]),"home-hero-info-after":g(()=>[v(f.$slots,"home-hero-info-after",{},void 0,!0)]),"home-hero-actions-after":g(()=>[v(f.$slots,"home-hero-actions-after",{},void 0,!0)]),"home-hero-image":g(()=>[v(f.$slots,"home-hero-image",{},void 0,!0)]),"home-hero-after":g(()=>[v(f.$slots,"home-hero-after",{},void 0,!0)]),"home-features-before":g(()=>[v(f.$slots,"home-features-before",{},void 0,!0)]),"home-features-after":g(()=>[v(f.$slots,"home-features-after",{},void 0,!0)]),"doc-footer-before":g(()=>[v(f.$slots,"doc-footer-before",{},void 0,!0)]),"doc-before":g(()=>[v(f.$slots,"doc-before",{},void 0,!0)]),"doc-after":g(()=>[v(f.$slots,"doc-after",{},void 0,!0)]),"doc-top":g(()=>[v(f.$slots,"doc-top",{},void 0,!0)]),"doc-bottom":g(()=>[v(f.$slots,"doc-bottom",{},void 0,!0)]),"aside-top":g(()=>[v(f.$slots,"aside-top",{},void 0,!0)]),"aside-bottom":g(()=>[v(f.$slots,"aside-bottom",{},void 0,!0)]),"aside-outline-before":g(()=>[v(f.$slots,"aside-outline-before",{},void 0,!0)]),"aside-outline-after":g(()=>[v(f.$slots,"aside-outline-after",{},void 0,!0)]),"aside-ads-before":g(()=>[v(f.$slots,"aside-ads-before",{},void 0,!0)]),"aside-ads-after":g(()=>[v(f.$slots,"aside-ads-after",{},void 0,!0)]),_:3}),E(Ea),v(f.$slots,"layout-bottom",{},void 0,!0)],2)):(i(),$(V,{key:1}))}}}),nl=I(el,[["__scopeId","data-v-5d98c3a5"]]),tl={Layout:nl,enhanceApp:({app:e})=>{e.component("Badge",$t)}},sl="# 文档站\n\n本目录是 `think-enums` 的 VitePress 文档源，发布到 GitHub Pages 站点根目录：`https://initearth.github.io/think-enums/`。\n\n## 本地开发\n\n在仓库根目录运行：\n\n```bash\nnpm install\nnpm run docs:dev      # http://localhost:5173/think-enums/\nnpm run docs:build    # 产物在 docs/.vitepress/dist\nnpm run docs:preview\nnpm run lint          # ESLint + eslint-plugin-vue\n```\n\n`base` 默认为 `/think-enums/`。如需在本地用根路径预览，可覆盖：\n\n```bash\nVITEPRESS_BASE=/ npm run docs:dev\n```\n\n本文件通过 `config.js` 的 `srcExclude` 配置保留在仓库中，但不会发布为站点页面。\n\n## 发布流程\n\n`.github/workflows/docs.yml` 在以下情况触发：\n\n- 推送 `v*` tag：构建后把产物提交到 `gh-pages` 分支根目录\n- 手动运行：Actions → docs → Run workflow\n\n发布使用 `peaceiris/actions-gh-pages`，配置 `publish_branch: gh-pages`、`publish_dir: docs/.vitepress/dist`、`keep_files: true`。首次运行时会自动创建 `gh-pages` 分支。\n\nGitHub Pages 设置为 **Deploy from a branch**，分支 `gh-pages`、目录 `/ (root)`。\n\n## 配置说明\n\n`docs/.vitepress/config.js` 顶部常量维护仓库、包名与标题。修改 `REPO` 后，`base` 会随之变化，静态资源路径也会同步调整。\n\n配置直接导出普通对象，没有引入 `defineConfig` 辅助函数；这避免了当前 Windows 环境下 VitePress 1.6.x 构建阶段的模块解析问题，不影响站点功能。\n\n## 主题样式\n\n全站按 [MyTSA admin panel](https://initearth.github.io/mytsa-admin-iframe/panel.html) 的后台风格重写，采用 [layui](https://github.com/layui/layui) `2.13.9` 的 `layui-layout-admin` 结构：顶栏 + 深色侧栏 + 页签栏 + 卡片内容区。侧栏宽 230px，折叠后进入 60px 迷你模式；首页和 Markdown 文档页共用同一套框架。\n\n- `Layout.vue` 自行组织顶栏、页签栏、左侧菜单和内容卡片，不再依赖 VitePress 默认三栏布局或右侧大纲。\n- 顶栏左侧提供菜单折叠、文档首页和刷新入口；右侧提供搜索（`Ctrl+K` / `/`）、亮/暗模式、主题设置、GitHub 外链、更多面板和移动端目录抽屉。设置面板提供 8 组与 MyTSA 一致的配色，选择结果写入 `localStorage`，刷新后保留。\n- 文档正文保留细线表格、圆角代码块与一键复制、Note / Tip / Warning / Danger 提示块、阅读反馈和卡片式上一篇/下一篇；本页大纲改为正文卡片内的横向链接。\n- `Home.vue` 是后台工作台风格的首页内容：项目概览、快速安装、核心能力和文档导航，数据来自 `docs/index.md` 的 frontmatter。首页不再使用独立的 Hero 页面。\n- `custom.css` 的变量与参考项目的 `theme/admin/css/variables.css` 对齐，负责面板尺寸、迷你侧栏、页签/卡片样式、工作台首页和 VitePress 正文桥接。\n\n默认配色可在 `custom.css` 顶部的 `--docs-accent`、`--docs-side-bg`、`--docs-header-bg` 等变量中调整；新增可选配色时同步修改 `Layout.vue` 的 `colorSchemes`，不要直接修改 `node_modules` 中的 layui 文件。\n\n## 内容结构\n\n```text\ndocs/\n├── .vitepress/\n│   ├── config.js\n│   └── theme/\n│       ├── Home.vue          工作台首页内容\n│       ├── Layout.vue        统一后台框架与主题设置\n│       ├── index.js          主题入口与 layui CSS 引入\n│       └── custom.css        布局尺寸、正文桥接与首页样式\n├── index.md                  首页数据与 frontmatter\n├── changelog.md              版本说明（不维护根目录 CHANGELOG.md）\n├── guide/                    使用指南\n├── api/                      API 参考\n└── public/                   logo / favicon\n```\n\n新增页面后，记得同步更新 `config.js` 的 `nav` 或 `sidebar`。\n",al=`# 关于我们

think-enums 是一个面向 ThinkPHP 8 的枚举增强工具，提供枚举定义、多语言描述、缓存与生命周期管理等能力。

## 项目信息

- 源码仓库：[GitHub](https://github.com/initearth/think-enums)
- 包地址：[Packagist](https://packagist.org/packages/initearth/think-enums)
- 开源协议：MIT

## 参与贡献

欢迎通过 Issue 反馈问题，或通过 Pull Request 参与文档与代码改进。
`,ol="# EnumEnhance\n\n`Initearth\\ThinkEnums\\support\\EnumEnhance` 是枚举语义 trait，适用于 `BackedEnum`。\n\n## 基础查询\n\n| 方法 | 返回 | 说明 |\n| --- | --- | --- |\n| `names()` | `list<string>` | 全部 case name |\n| `values()` | `list<int\\|string>` | 全部 backing value |\n| `hasName(string $name)` | `bool` | 区分大小写 |\n| `hasValue(int\\|string $value)` | `bool` | 严格区分类型；歧义值返回 `false` |\n| `hasAmbiguousValue(int\\|string $value)` | `bool` | 是否为重复 backing value |\n| `assertUniqueValues()` | `void` | 存在重复值时抛 `DuplicateValueException` |\n\n## 解析\n\n| 方法 | 说明 |\n| --- | --- |\n| `tryFromName(string $name)` | 按 name 查找，未命中返回 `null` |\n| `fromName(string $name)` | 按 name 查找，未命中抛 `ValueError` |\n| `tryFromValue(int\\|string $value)` | 按 value 查找，未命中返回 `null` |\n| `fromValue(int\\|string $value)` | 按 value 查找，未命中或歧义时抛异常 |\n| `tryGuess(int\\|string $key)` | name 优先，其次 value；失败返回 `null` |\n| `guess(int\\|string $key)` | name 优先，其次 value；失败抛异常 |\n| `tryResolve(int\\|string $key, ResolveMode $mode)` | 按策略解析；失败返回 `null` |\n| `resolve(int\\|string $key, ResolveMode $mode)` | 按策略解析；失败抛异常 |\n| `fromValues(array $values)` | 批量按 value 解析为 case 列表 |\n\n`ResolveMode` 支持 `AUTO`、`NAME`、`VALUE`，详见[类型与异常](./types.md)。\n\n## 比较与映射\n\n| 方法 | 说明 |\n| --- | --- |\n| `is(BackedEnum $enum)` | 与另一个 case 全等比较 |\n| `isNot(BackedEnum $enum)` | `is()` 的反向 |\n| `isAny(array $enums)` | 是否命中列表中的任一 case |\n| `valueKey(int\\|string $value)` | 生成 `i:1` / `s:1` 形式的类型键 |\n| `map()` | 按原始 value 建立 case 映射 |\n| `mapByValueKey()` | 按类型键建立 case 映射 |\n\n## 描述与导出\n\n以下方法需要传入 `EnumI18n` 实例：\n\n| 方法 | 说明 |\n| --- | --- |\n| `label(EnumI18n $i18n, string $group)` | 当前 case 的描述 |\n| `labels(EnumI18n $i18n, string $group)` | name => 描述 |\n| `options(EnumI18n $i18n, string $group)` | `['label' => ..., 'value' => ...]` 列表 |\n| `toArray(EnumI18n $i18n, string $group)` | name / value / description 明细 |\n| `toSelectArray(EnumI18n $i18n, string $group)` | value => 描述 |\n| `toSelectArrayByValueKey(EnumI18n $i18n, string $group)` | 类型键 => 描述 |\n\n`toSelectArray()` 与 `map()` 遵循 PHP 数组键规则；纯数字字符串键会被转成整数。需要保留值类型时使用 `toSelectArrayByValueKey()`。\n\n## 内置文案\n\n```php\npublic static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array\n```\n\n返回按 case name 索引的兜底文案。默认实现返回空数组。\n",il=`# EnumI18n

\`Initearth\\ThinkEnums\\i18n\\EnumI18n\` 负责按当前语言集解析 case 描述。

## 构造函数

\`\`\`php
public function __construct(
    private readonly Lang $lang,
    private readonly string $langPath,
)
\`\`\`

- \`$lang\`：ThinkPHP 的 \`think\\Lang\` 实例
- \`$langPath\`：语言文件根目录，服务默认绑定为 \`<项目根>/lang\`

## 方法

| 方法 | 返回 | 说明 |
| --- | --- | --- |
| \`label(BackedEnum $case, string $group)\` | \`string\` | 按语言包、内置文案、case 名回退解析描述 |
| \`clear()\` | \`void\` | 清空描述缓存与语言文件快照 |

## 描述解析顺序

1. 当前语言集与分组的语言文件
2. case 所属枚举的 \`defaultMessages()\`
3. 格式化后的 case 名，例如 \`NOT_FOUND\` → \`Not Found\`

语言文件结构：

\`\`\`php
return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
    ],
];
\`\`\`

完整类名优先，短类名兜底；键名大小写不敏感。

## 扩展翻译源

继承后覆盖 \`load()\` 即可接入数据库、Redis 等翻译源：

\`\`\`php
protected function load(string $langset, string $group): array
{
    // 返回 ['类名或短类名' => ['CASE_NAME' => '文案']]
    return [];
}
\`\`\`

继承类需要绑定到 \`EnumI18n::class\` 键，才能被 \`EnumService\` 在 \`HttpEnd\` 自动清理。

## 静态门面

\`Initearth\\ThinkEnums\\facade\\EnumLabel\` 代理 \`EnumI18n\` 的公开方法：

\`\`\`php
use Initearth\\ThinkEnums\\facade\\EnumLabel;

EnumLabel::label(UserType::ADMINISTRATOR);
\`\`\`

门面依赖容器初始化，服务发现完成后可用。
`,ll="# API 参考\n\n本区是手写的核心 API 说明。`internal/` 下的类型属于内部实现，不承诺跨版本兼容。\n\n## 公开类型\n\n| 类型 | FQCN | 说明 |\n| --- | --- | --- |\n| [EnumEnhance](./enum-enhance.md) | `Initearth\\ThinkEnums\\support\\EnumEnhance` | 枚举语义 trait |\n| `EnhancedEnum` | `Initearth\\ThinkEnums\\contract\\EnhancedEnum` | 可选类型契约 |\n| [EnumI18n](./enum-i18n.md) | `Initearth\\ThinkEnums\\i18n\\EnumI18n` | 多语言描述服务 |\n| `EnumLabel` | `Initearth\\ThinkEnums\\facade\\EnumLabel` | 静态门面 |\n| `EnumService` | `Initearth\\ThinkEnums\\service\\EnumService` | ThinkPHP 服务 |\n| [类型与异常](./types.md) | — | `ResolveMode`、`HttpStatusCode`、异常类型 |\n\n## 静态门面\n\n`EnumLabel` 代理 `EnumI18n` 的公开方法，服务发现完成后可用：\n\n```php\nuse Initearth\\ThinkEnums\\facade\\EnumLabel;\n\nEnumLabel::label(UserType::ADMINISTRATOR);\n```\n\n## 可选：生成 PHPDoc 文档\n\n可按需用 phpDocumentor 生成反射文档到 `docs/public/api/generated`：\n\n```bash\ncomposer require --dev phpdocumentor/phpdocumentor\nvendor/bin/phpdoc -d src -t docs/public/api/generated --template=default\n```\n\n生成目录仅本地按需生成，不参与线上构建。\n",rl=`# 类型与异常

## EnhancedEnum

\`Initearth\\ThinkEnums\\contract\\EnhancedEnum\` 是可选契约，用于类型约束与 \`instanceof\` 判断。

\`\`\`php
use Initearth\\ThinkEnums\\contract\\EnhancedEnum;
use Initearth\\ThinkEnums\\support\\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
}
\`\`\`

契约定义了 \`EnhancedEnum::DEFAULT_GROUP\` 常量与 \`defaultMessages()\` 方法签名。

## ResolveMode

\`Initearth\\ThinkEnums\\enums\\ResolveMode\` 提供三种解析策略：

| 成员 | 行为 |
| --- | --- |
| \`AUTO\` | 先按 name，再按 value |
| \`NAME\` | 仅按 name，且要求输入为字符串 |
| \`VALUE\` | 仅按 backing value，严格区分类型 |

\`\`\`php
use Initearth\\ThinkEnums\\enums\\ResolveMode;

UserType::resolve(1, ResolveMode::VALUE);
\`\`\`

## HttpStatusCode

\`Initearth\\ThinkEnums\\enums\\HttpStatusCode\` 内置常用 HTTP 状态码，case 使用语义化名称：

\`\`\`php
use Initearth\\ThinkEnums\\enums\\HttpStatusCode;

HttpStatusCode::NOT_FOUND->statusClass();               // 4
HttpStatusCode::NOT_FOUND->isClientError();             // true
HttpStatusCode::OK->isSuccess();                        // true
HttpStatusCode::FOUND->isRedirect();                    // true
HttpStatusCode::INTERNAL_SERVER_ERROR->isServerError(); // true

HttpStatusCode::fromValue(404);                         // HttpStatusCode::NOT_FOUND
\`\`\`

该枚举不内置文案，默认回退为格式化后的 case 名，本地化交由语言包。

## DuplicateValueException

\`Initearth\\ThinkEnums\\exception\\DuplicateValueException\` 继承 \`\\ValueError\`，在重复 backing value 导致无法唯一解析时抛出：

\`\`\`php
use Initearth\\ThinkEnums\\exception\\DuplicateValueException;

try {
    UserType::assertUniqueValues();
} catch (DuplicateValueException $e) {
    // 处理重复值定义
}
\`\`\`

由于它继承自 \`\\ValueError\`，也可用 \`catch (\\ValueError $e)\` 统一捕获非法值异常。
`,cl=`# 版本说明

本项目不维护根目录 \`CHANGELOG.md\`。版本变更以 Git 提交历史与 [GitHub Releases](https://github.com/initearth/think-enums/releases) 为准，并遵循 [语义化版本](https://semver.org/lang/zh-CN/)。

## 版本文档

文档发布到站点根目录，始终对应最新稳定版：\`https://initearth.github.io/think-enums/\`。版本变更记录见 GitHub Releases。

## 查看已安装版本

\`\`\`bash
composer show initearth/think-enums
\`\`\`

输出中的 \`versions\` 字段即当前安装版本，可与 GitHub Releases 中的标签对应。

## 变更追踪

- [提交历史](https://github.com/initearth/think-enums/commits/main)
- [GitHub Releases](https://github.com/initearth/think-enums/releases)
`,ul=`# 定义枚举

## 引入 trait

只需要 \`use EnumEnhance\`。需要类型约束时再实现 \`EnhancedEnum\`：

\`\`\`php
use Initearth\\ThinkEnums\\contract\\EnhancedEnum;
use Initearth\\ThinkEnums\\support\\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;

    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return [
            'ADMINISTRATOR' => '管理员',
            'MODERATOR'     => '主持人',
        ];
    }
}
\`\`\`

## 内置文案

\`defaultMessages()\` 可选，trait 默认返回空数组。描述解析优先级为：

1. 当前语言集的语言包
2. \`defaultMessages()\` 中按 case name 的文案
3. 格式化后的 case 名（\`NOT_FOUND\` → \`Not Found\`）

\`$group\` 传入时已归一化为小写，可按分组返回不同文案：

\`\`\`php
public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
{
    return $group === 'admin'
        ? ['ADMINISTRATOR' => '系统管理员']
        : ['ADMINISTRATOR' => '管理员'];
}
\`\`\`

## 启动自检

重复 backing value 无法按值唯一确定 case。启动时可主动检查：

\`\`\`php
UserType::assertUniqueValues();
\`\`\`

存在重复值时抛 \`DuplicateValueException\`，该异常继承自 \`\\ValueError\`。

## 下一步

- [多语言](./i18n.md) — 配置语言包与自定义翻译源
- [EnumEnhance API](../api/enum-enhance.md) — 全部解析与导出方法
`,dl="# 常见问题\n\n## 枚举相关\n\n**Q：必须继承某个基类吗？**\n\n不需要。只需在枚举中 `use Initearth\\ThinkEnums\\support\\EnumEnhance`。需要类型约束时再实现 `EnhancedEnum`。\n\n**Q：`hasValue('1')` 为什么是 `false`？**\n\nbacking value 严格区分类型。整数枚举 `UserType: int` 的 `1` 与字符串 `'1'` 不相等。需要保留值类型时可使用 `valueKey()` 与 `mapByValueKey()`。\n\n**Q：两个 case 使用同一个 value 会怎样？**\n\n按值解析会抛 `DuplicateValueException`，`try*` 系列返回 `null`，`toSelectArray()` 抛异常，`map()` 跳过歧义值。启动时建议调用 `assertUniqueValues()` 自检。\n\n## 多语言相关\n\n**Q：语言包键该写完整类名还是短类名？**\n\n推荐完整类名，例如 `app\\enum\\UserType::class`。短类名仅在无命名冲突时作为兜底。\n\n**Q：可以在没有 ThinkPHP 的项目里使用吗？**\n\n解析、比较、导出等语义 API 只需要 Composer 自动加载。描述 API 依赖 `EnumI18n` 与 `think\\Lang`，因此仍需要本包依赖中的 ThinkPHP 组件。\n\n**Q：切换语言后需要手动清缓存吗？**\n\n不需要。描述缓存的指纹包含语言集、分组、类名与 case 名，切换语言集后会自然命中不同条目。\n\n## 部署相关\n\n**Q：文档站链接打不开？**\n\n文档发布在站点根目录：`https://initearth.github.io/think-enums/`。若打开后是 404，请确认 GitHub Pages 的 Source 为 `gh-pages` 分支、`/ (root)` 目录。\n\n**Q：服务发现后门面仍然不可用？**\n\n请确认已执行 `php think service:discover`，并且 `EnumLabel` 调用发生在容器初始化之后。\n",ml=`# 多语言

## 语言文件

语言文件位于 \`<项目根>/lang/<语言集>/<分组>.php\`，默认分组为 \`enums\`：

\`\`\`php
// lang/zh-cn/enums.php
use app\\enum\\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR'     => '主持人',
    ],
];
\`\`\`

键格式为 \`<枚举类名> => [<case name> => 文案]\`，大小写不敏感。优先按完整类名匹配，未命中时回退到短类名。不同命名空间下的同名短类建议使用完整类名键区分。

## 分组

自定义分组作为第二个参数传入：

\`\`\`php
$i18n->label(UserType::ADMINISTRATOR, 'custom');
\`\`\`

分组名会统一转小写，读取 \`lang/<语言集>/custom.php\`，并以归一化后的值调用 \`defaultMessages()\`。

## 语言集与校验

语言集来自 ThinkPHP 的 \`Lang::getLangSet()\`，框架原有的 \`?lang=en\`、请求头、Cookie 侦测机制继续有效。

语言集与分组名只允许字母、数字、\`-\`、\`_\`，其它字符会抛 \`InvalidArgumentException\`，避免路径穿越。

## 自定义路径

默认语言路径为项目根目录下的 \`lang/\`。需要自定义时重新绑定容器：

\`\`\`php
use Initearth\\ThinkEnums\\i18n\\EnumI18n;

$this->app->instance(EnumI18n::class, new EnumI18n(
    $this->app->make('lang'),
    $this->app->getRootPath() . 'resources' . DIRECTORY_SEPARATOR . 'lang'
));
\`\`\`

## 自定义翻译源

需要接入数据库、Redis 等翻译源时，继承 \`EnumI18n\` 并覆盖：

\`\`\`php
protected function load(string $langset, string $group): array
{
    // 返回 ['类名或短类名' => ['CASE_NAME' => '文案']]
    return [];
}
\`\`\`

若仍希望自动清理，请把子类绑定到 \`EnumI18n::class\` 键。

## 下一步

- [缓存与生命周期](./lifecycle.md)
- [EnumI18n API](../api/enum-i18n.md)
`,vl=`# 简介

\`think-enums\` 是一个 PHP 枚举增强包，在原生 \`BackedEnum\` 之上提供语义解析、比较、导出与可替换的多语言描述，并内置 ThinkPHP 8 适配。

## 解决什么问题

原生枚举只提供 \`from()\` / \`tryFrom()\` 与 \`cases()\`。实际业务里通常还需要：

- 按 case name 或 value 解析，并严格区分整数与字符串
- 导出给前端的 \`options\` / \`select\` 数据
- 同一枚举在不同语言下输出不同文案
- 在队列、CLI 等常驻进程里限制缓存增长
- 在启动时发现重复 backing value，避免歧义解析

本包把这些能力收敛到一个 trait 和一个可替换的描述服务中。

## 设计原则

1. **不接管应用** —— 枚举不继承基类，只需 \`use EnumEnhance\`。
2. **失败要吵** —— 歧义值、非法值优先抛异常，\`try*\` 系列才返回 \`null\`。
3. **描述可替换** —— 描述经由 \`EnumI18n\`，可继承并覆盖 \`load()\` 接入其它翻译源。
4. **常驻进程友好** —— 描述与语言快照均有 LRU 上限，并可手动 \`clear()\`。

## 下一步

- [环境要求](./requirements.md) — 确认 PHP 与框架版本
- [安装](./installation.md) — Composer 安装与服务发现
- [快速开始](./quickstart.md) — 五分钟跑通描述输出
`,hl=`# 安装

## Composer 安装

\`\`\`bash
composer require initearth/think-enums
php think service:discover
\`\`\`

服务发现会把 \`Initearth\\ThinkEnums\\service\\EnumService\` 注册到 ThinkPHP 应用，无需发布配置文件。

## 确认安装成功

\`\`\`bash
composer show initearth/think-enums
\`\`\`

输出中的 \`versions\` 一行即实际安装版本，可与 GitHub Releases 中的标签对应。

## 最小接入

在枚举中引入 trait：

\`\`\`php
use Initearth\\ThinkEnums\\support\\EnumEnhance;

enum UserType: int
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
\`\`\`

在控制器中注入描述服务：

\`\`\`php
use Initearth\\ThinkEnums\\i18n\\EnumI18n;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }
}
\`\`\`

::: tip 不需要继承基类
\`EnhancedEnum\` 是可选契约，仅在需要类型约束或 \`instanceof\` 判断时实现。
:::

## 下一步

- [快速开始](./quickstart.md) — 补上语言包与路由
- [定义枚举](./enums.md) — 了解 \`defaultMessages()\`
`,fl=`# 缓存与生命周期

\`EnumI18n\` 在首次读取语言文件时按语言集与分组建立快照，并缓存描述结果。

## 缓存上限

| 缓存项 | 上限 | 淘汰策略 |
| --- | --- | --- |
| 描述结果 | 256 条 | LRU |
| 语言文件快照 | 32 份 | LRU |

缓存按实例隔离，语言快照按 \`langset|group\` 索引。

## 请求结束清理

\`EnumService\` 监听 \`HttpEnd\`，仅在容器中确实创建过 \`EnumI18n\` 实例时触发清理：

\`\`\`php
$this->app->make(EnumI18n::class)->clear();
\`\`\`

\`clear()\` 同时清空描述缓存与语言文件快照。

## 常驻进程

队列、CLI、Swoole 等常驻进程不会收到 \`HttpEnd\`，需要在任务边界手动清理：

\`\`\`php
use Initearth\\ThinkEnums\\i18n\\EnumI18n;

final class ExportJob
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function handle(): void
    {
        // 使用枚举描述...

        $this->i18n->clear();
    }
}
\`\`\`

自行 \`new EnumI18n(...)\` 创建的实例不受服务管理，也需要自行清理。继承 \`EnumI18n\` 时，请把子类绑定到 \`EnumI18n::class\` 键，否则自动清理不会覆盖子类实例。
`,pl=`# 快速开始

下面用 ThinkPHP 8.1 项目结构演示：定义枚举、配置语言包、注入描述服务。

## 1. 定义枚举

\`app/enum/UserType.php\`：

\`\`\`php
<?php

namespace app\\enum;

use Initearth\\ThinkEnums\\contract\\EnhancedEnum;
use Initearth\\ThinkEnums\\support\\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
\`\`\`

## 2. 配置语言包

\`lang/zh-cn/enums.php\`：

\`\`\`php
<?php

use app\\enum\\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR'     => '主持人',
    ],
];
\`\`\`

\`lang/en/enums.php\`：

\`\`\`php
<?php

use app\\enum\\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => 'Administrator',
        'MODERATOR'     => 'Moderator',
    ],
];
\`\`\`

完整类名优先，短类名 \`UserType\` 也可作为兜底键。

## 3. 控制器注入

\`app/controller/UserController.php\`：

\`\`\`php
<?php

namespace app\\controller;

use app\\enum\\UserType;
use Initearth\\ThinkEnums\\i18n\\EnumI18n;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function index()
    {
        return json([
            'label'   => UserType::ADMINISTRATOR->label($this->i18n),
            'options' => UserType::options($this->i18n),
        ]);
    }
}
\`\`\`

\`route/app.php\`：

\`\`\`php
<?php

use think\\facade\\Route;

Route::get('users', 'UserController/index');
\`\`\`

访问 \`/users\` 将得到类似输出：

\`\`\`json
{
  "label": "管理员",
  "options": [
    { "label": "管理员", "value": 0 },
    { "label": "主持人", "value": 1 }
  ]
}
\`\`\`

::: tip 切换语言
ThinkPHP 的 \`?lang=en\`、请求头、Cookie 等语言侦测机制继续有效，无需额外配置。
:::

## 完整示例

仓库中的 \`examples/\` 目录包含上述文件及静态门面、自定义语言路径、队列清理示例，详见 [示例说明](https://github.com/initearth/think-enums/tree/main/examples)。
`,gl=`# 环境要求

安装前请确认运行环境满足下表，否则 Composer 会在依赖解析阶段拒绝安装。

## 版本矩阵

| 项目 | 最低版本 | 推荐版本 | 说明 |
| --- | --- | --- | --- |
| PHP | 8.4 | 8.4 | 使用了 PHP 8.4 的非对称属性可见性等语法 |
| \`topthink/framework\` | 8.1 | 8.1 | 用于 \`Lang\`、容器与服务发现 |
| 扩展 | 无强制要求 | \`json\`、\`mbstring\` | CI 安装这两项扩展 |
| \`phpunit/phpunit\` | 11.5 | 11.5 | 仅开发依赖 |

## 框架兼容

- **ThinkPHP 8.1**：通过服务发现注册 \`EnumService\`，自动绑定 \`EnumI18n\`
- **其它 Composer 项目**：可使用语义解析、比较与导出 API；描述 API 仍依赖 \`think\\Lang\`

## 检查环境

\`\`\`bash
php -v
composer show topthink/framework
\`\`\`

::: warning PHP 8.3 及以下
\`composer.json\` 将 PHP 约束为 \`^8.4\`。PHP 8.3 及以下无法通过 \`composer require\` 安装，不存在降级绕过的配置。
:::

## 下一步

- [安装](./installation.md)
- [快速开始](./quickstart.md)
`,bl=`---
layout: home

hero:
  name: think-enums
  badge: PHP 8.4+ · ThinkPHP 8.1+
  text: PHP 枚举增强与多语言描述
  tagline: 原生 BackedEnum 负责取值，本包补充语义解析、比较、导出与可替换描述。
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/quickstart
    - theme: alt
      text: 在 GitHub 查看
      link: https://github.com/initearth/think-enums

features:
  - title: 语义 API
    details: 按 name、value 或自动策略解析，严格区分整数与字符串 backing value。
    link: /api/enum-enhance
  - title: 安全导出
    details: 重复值检测、类型保留的值键，以及面向前端的 options / select 映射。
    link: /guide/enums
  - title: ThinkPHP 集成
    details: 服务发现自动注册 EnumI18n，语言包、内置文案与 case 名三级回退。
    link: /guide/i18n
  - title: 常驻进程友好
    details: 描述缓存与语言快照按 LRU 限制，任务边界可手动清理。
    link: /guide/lifecycle

install:
  title: 快速安装
  commands:
    - composer require initearth/think-enums
    - php think service:discover

status:
  - label: 稳定版本
    value: GitHub Releases
  - label: 运行环境
    value: PHP 8.4+
  - label: 框架支持
    value: ThinkPHP 8.1+
  - label: 开源协议
    value: MIT

---
`,Fe=[{id:"default",label:"默认青",accent:"#16baaa",side:"#23292e",logo:"#23292e",shades:["#e8f7f5","#a3e4dc","#16baaa","#0f8f83","#09645c"]},{id:"red",label:"中国红",accent:"#f5222d",side:"#4a1c1e",logo:"#f5222d",shades:["#fdecec","#f8b4b4","#f5222d","#b71c1c","#7a1010"]},{id:"orange",label:"亮丽橙",accent:"#ffb800",side:"#45350c",logo:"#ffb800",shades:["#fff8e6","#ffdb80","#ffb800","#cc9300","#996e00"]},{id:"yellow",label:"明快黄",accent:"#fadb14",side:"#473f15",logo:"#fadb14",shades:["#fffbe6","#fff08a","#fadb14","#b89e00","#7a6700"]},{id:"green",label:"清新绿",accent:"#16baaa",side:"#10413c",logo:"#16baaa",shades:["#e8f7f5","#a3e4dc","#16baaa","#0f8f83","#09645c"]},{id:"blue",label:"天空蓝",accent:"#1e9fff",side:"#0e2d43",logo:"#1e9fff",shades:["#ecf5ff","#a3c9f7","#1e9fff","#1677cc","#0f5496"]},{id:"indigo",label:"深靛蓝",accent:"#3f51b5",side:"#1b2041",logo:"#3f51b5",shades:["#e8eaf6","#9fa8da","#3f51b5","#283593","#151b54"]},{id:"purple",label:"贵族紫",accent:"#a233c6",side:"#3b1547",logo:"#a233c6",shades:["#f6ecfb","#d3a0e6","#a233c6","#7d2799","#5a1d70"]}];function Sn(e){return Fe.find(n=>n.id===e)??Fe[0]}function kl(e,n){return{"--docs-accent":e.accent,"--docs-side-bg":e.side,"--docs-logo-bg":n?e.side:e.logo,"--docs-header-bg":n?"#232324":e.id==="default"?"#fafafa":e.shades[3],"--docs-tab-bg":n?"#232324":e.shades[0],"--docs-header-text":n?"rgba(255, 255, 255, 0.8)":e.id==="default"?"#000000":"#ffffff","--docs-tab-text":n?"rgba(255, 255, 255, 0.8)":"#000000","--vp-c-brand-1":n?e.accent:e.shades[3],"--vp-c-brand-2":e.shades[4],"--vp-c-brand-3":e.accent,"--vp-c-brand-soft":`${e.accent}1f`}}const _l={class:"docs-workbench"},yl={class:"layui-card docs-welcome-card"},$l={class:"layui-card-body"},El={class:"docs-welcome"},Pl={class:"docs-welcome-mark"},Tl=["src"],Sl={class:"docs-welcome-content"},Ll={class:"docs-welcome-title"},Il={key:0,class:"layui-badge layui-bg-green"},wl={class:"docs-welcome-lead"},xl={class:"docs-welcome-tagline"},Vl={class:"docs-welcome-actions"},Al=["href","target","rel"],Cl={key:0,class:"docs-welcome-status"},Ml={class:"docs-status-label"},Nl={class:"layui-row layui-col-space10 docs-workbench-grid"},Hl={class:"layui-col-xs12 layui-col-md5"},Rl={class:"layui-card docs-workbench-card"},Ol={class:"layui-card-header"},Bl={class:"layui-card-body"},Dl={class:"docs-install-steps"},Ul={class:"docs-step-no"},Fl={class:"layui-col-xs12 layui-col-md7"},ql={class:"layui-card docs-workbench-card"},Gl={class:"layui-card-body docs-feature-list"},jl=["href","target","rel"],Kl={class:"docs-feature-text"},zl={class:"layui-card docs-workbench-card"},Wl={class:"layui-card-body"},Ql={class:"layui-row layui-col-space15 docs-quick-grid"},Jl=["href"],Yl={__name:"Home",props:{frontmatter:{type:Object,default:()=>({})},base:{type:String,default:"/"},logo:{type:String,default:""}},setup(e){const n=e,t=_(()=>n.frontmatter.hero??{}),s=_(()=>t.value.actions??[]),a=_(()=>n.frontmatter.features??[]),d=_(()=>n.frontmatter.install??{}),m=_(()=>n.frontmatter.status??[]),h=_(()=>n.logo||"/logo.svg"),f=["layui-icon-engine","layui-icon-auz","layui-icon-set","layui-icon-util"],L=[{title:"快速开始",detail:"安装、注入服务并运行第一个枚举",link:"/guide/quickstart",icon:"layui-icon-release"},{title:"定义枚举",detail:"语义解析、比较与前端导出",link:"/guide/enums",icon:"layui-icon-component"},{title:"多语言",detail:"语言包、回退顺序与自定义路径",link:"/guide/i18n",icon:"layui-icon-template-1"},{title:"API 参考",detail:"EnumEnhance 与 EnumI18n 方法速查",link:"/api/",icon:"layui-icon-read"}];function V(H=""){return/^(https?:)?\/\//.test(H)}function P(H=""){const C=n.base;return H.startsWith(C)?H:`${C.replace(/\/$/,"")}/${H.replace(/^\//,"")}`}function x(H=""){return V(H)?H:P(H)}function R(H){return f[H%f.length]}return(H,C)=>(i(),u("div",_l,[o("div",yl,[C[0]||(C[0]=o("div",{class:"layui-card-header"},[Q(" 项目概览 "),o("span",{class:"docs-card-subtitle"},"think-enums documentation")],-1)),o("div",$l,[o("div",El,[o("div",Pl,[o("img",{src:P(h.value),alt:""},null,8,Tl)]),o("div",Sl,[o("div",Ll,[o("h1",null,S(t.value.name),1),t.value.badge?(i(),u("span",Il,S(t.value.badge),1)):k("",!0)]),o("p",wl,S(t.value.text),1),o("p",xl,S(t.value.tagline),1),o("div",Vl,[(i(!0),u(O,null,U(s.value,A=>(i(),u("a",{key:A.text,href:x(A.link),target:V(A.link)?"_blank":void 0,rel:V(A.link)?"noreferrer":void 0,class:w(["layui-btn layui-btn-sm",A.theme==="alt"?"layui-btn-primary":"layui-btn-normal"])},S(A.text),11,Al))),128))]),m.value.length?(i(),u("div",Cl,[(i(!0),u(O,null,U(m.value,A=>(i(),u("span",{key:A.label,class:"docs-status-item"},[o("span",Ml,S(A.label),1),o("strong",null,S(A.value),1)]))),128))])):k("",!0)])])])]),o("div",Nl,[o("div",Hl,[o("div",Rl,[o("div",Ol,S(d.value.title||"快速安装"),1),o("div",Bl,[o("div",Dl,[(i(!0),u(O,null,U(d.value.commands??[],(A,F)=>(i(),u("div",{key:`${F}-${A}`,class:"docs-install-step"},[o("span",Ul,S(F+1),1),o("code",null,S(A),1)]))),128))]),C[1]||(C[1]=o("p",{class:"docs-install-note"},[o("i",{class:"layui-icon layui-icon-ok-circle"}),Q(" 服务发现自动注册 EnumI18n ")],-1))])])]),o("div",Fl,[o("div",ql,[C[3]||(C[3]=o("div",{class:"layui-card-header"},[Q(" 核心能力 "),o("span",{class:"docs-card-subtitle"},"点击能力查看对应文档")],-1)),o("div",Gl,[(i(!0),u(O,null,U(a.value,(A,F)=>(i(),u("a",{key:A.title,class:"docs-feature-item",href:x(A.link??"/guide/"),target:V(A.link??"/guide/")?"_blank":void 0,rel:V(A.link??"/guide/")?"noreferrer":void 0},[o("i",{class:w(["layui-icon",R(F)])},null,2),o("span",Kl,[o("strong",null,S(A.title),1),o("small",null,S(A.details),1)]),C[2]||(C[2]=o("i",{class:"layui-icon layui-icon-right docs-feature-arrow"},null,-1))],8,jl))),128))])])])]),o("div",zl,[C[4]||(C[4]=o("div",{class:"layui-card-header"},[Q(" 文档导航 "),o("span",{class:"docs-card-subtitle"},"常用入口")],-1)),o("div",Wl,[o("div",Ql,[(i(),u(O,null,U(L,A=>o("div",{key:A.title,class:"layui-col-xs12 layui-col-sm6 layui-col-lg3"},[o("a",{class:"docs-quick-link",href:x(A.link)},[o("i",{class:w(["layui-icon",A.icon])},null,2),o("strong",null,S(A.title),1),o("span",null,S(A.detail),1)],8,Jl)])),64))])])])]))}},Xl={class:"layui-header docs-header"},Zl={class:"layui-nav layui-layout-left docs-header-left"},er={class:"layui-nav-item","lay-unselect":""},nr=["aria-label","aria-expanded"],tr={class:"layui-nav layui-layout-right docs-header-right"},sr={class:"layui-nav-item layui-hide-xs"},ar=["href"],or={class:"layui-nav-item layui-hide-xs"},ir=["href"],lr={class:"layui-nav-item layui-hide-xs"},rr=["href"],cr={class:"layui-nav-item layui-hide-xs"},ur=["href"],dr={class:"layui-nav-item"},mr=["aria-label"],vr={class:"layui-side docs-side"},hr={class:"layui-side-scroll"},fr={class:"layui-logo docs-side-logo",title:"返回文档首页"},pr=["href"],gr=["src"],br={id:"side"},kr={"lay-filter":"docs-sidebar",class:"layui-nav arrow mytsa-menu layui-nav-tree mytsa-nav-tree"},_r=["href","target","rel","onClick"],yr=["onClick"],$r={key:2,class:"layui-nav-child"},Er=["href","target","rel","onClick"],Pr=["onClick"],Tr={key:2,class:"layui-nav-child docs-nav-subchild"},Sr=["href","target","rel"],Lr={key:1,type:"button"},Ir={class:"layui-body docs-body"},wr={class:"mytsa-tab-page docs-tab-page"},xr={class:"layui-tab-item layui-show"},Vr={class:"docs-body-inner"},Ar={class:"docs-main-column"},Cr={class:"layui-card-header"},Mr={class:"docs-card-path"},Nr={key:0,class:"layui-card docs-action-card"},Hr={class:"layui-card-body"},Rr={class:"docs-feedback"},Or=["aria-pressed"],Br=["aria-pressed"],Dr={class:"docs-pager"},Ur=["href","target","rel"],Fr=["href","target","rel"],qr={key:0,class:"layui-card docs-toc-card"},Gr={class:"layui-card-body"},jr={class:"docs-toc-nav"},Kr=["href","onClick"];let G=null;function ye(){var n;if(!G)return;const e=G;G=null,(n=e.close)==null||n.call(e)}const zr={__name:"Layout",setup(e){var yn,$n;const n=(($n=(yn=_t())==null?void 0:yn.appContext)==null?void 0:$n.provides)??{},t=Reflect.ownKeys(n).map(r=>n[r]).find(r=>r&&r.site&&r.page&&r.frontmatter)??{},s=t.site??_(()=>({})),a=t.page??_(()=>({})),d=t.frontmatter??_(()=>({}));function m(r=""){return/^(https?:)?\/\//.test(r)}function h(r=""){var p;if(m(r))return r;const l=((p=s.value)==null?void 0:p.base)||"/";return r.startsWith(l)?r:`${l.replace(/\/$/,"")}/${r.replace(/^\//,"")}`}function f(r=""){return m(r)?' target="_blank" rel="noopener noreferrer"':""}const L=_(()=>d.value.layout==="home"),V=_(()=>{var r,l;return((l=(r=s.value)==null?void 0:r.themeConfig)==null?void 0:l.logo)||"/logo.svg"}),P=N(""),x=N(!1),R=N(!1),H=N(!1),C=N(""),A=N([]),F=N("default"),K=N({});let B=null,j=!1;const z=new AbortController;let J=null,xe=null,fe=null,ce=null;const de=new WeakMap,ue=new Set,pe=new Set;function en(r){const l=window.requestAnimationFrame(()=>{pe.delete(l),j||r()});return pe.add(l),l}function Dn(){pe.forEach(r=>window.cancelAnimationFrame(r)),pe.clear()}function nn(r,l=""){try{return window.localStorage.getItem(r)??l}catch{return l}}function tn(r,l){try{window.localStorage.setItem(r,l)}catch{}}function Un(r=""){const l=r.replace("#",""),p=parseInt(l.slice(0,2),16),T=parseInt(l.slice(2,4),16),b=parseInt(l.slice(4,6),16);return(p*299+T*587+b*114)/1e3>160}function sn(r,l=!0){const p=Sn(r);F.value=p.id,Object.entries(kl(p,x.value)).forEach(([T,b])=>{document.documentElement.style.setProperty(T,b)}),l&&tn("docs-color",F.value)}function an(r){x.value=r,document.documentElement.classList.toggle("dark",x.value);const l=document.querySelector('meta[name="theme-color"]');l&&l.setAttribute("content",x.value?"#17171a":"#ffffff"),sn(F.value,!1)}function Fn(){F.value=Sn(nn("docs-color","default")).id,an(nn("docs-theme","light")==="dark")}function on(){an(!x.value),tn("docs-theme",x.value?"dark":"light")}const Y=_(()=>{var l;const r=(((l=a.value)==null?void 0:l.relativePath)||"index.md").replace(/\\/g,"/").replace(/\.md$/,"");return r==="index"||r==="README"?"/":/\/index$/.test(r)?`/${r.replace(/\/index$/,"")}/`:`/${r}`});function Ve(r,l=[]){return Array.isArray(r)?r.forEach(p=>{p.link&&l.push({text:p.text,link:p.link}),p.items&&Ve(p.items,l)}):r&&typeof r=="object"&&Object.values(r).forEach(p=>Ve(p,l)),l}const ln=_(()=>{var l,p;const r=((p=(l=s.value)==null?void 0:l.themeConfig)==null?void 0:p.sidebar)??{};return Array.isArray(r)?r:Object.values(r)[0]??[]}),rn=["layui-icon-home","layui-icon-component","layui-icon-util","layui-icon-app"],qn={开始使用:"layui-icon-home",核心能力:"layui-icon-component",API:"layui-icon-util",帮助与资源:"layui-icon-app",项目信息:"layui-icon-read"};function cn(r,l=0){return qn[r]??rn[l%rn.length]}function Gn(r){var l;return!!((l=r.items)!=null&&l.length)&&K.value[r.text]!==!1}function jn(r,l){var p;return!!((p=l.items)!=null&&p.length)&&K.value[`${r.text}/${l.text}`]!==!1}const ge=_(()=>Ve(ln.value)),me=_(()=>{const r=ge.value.findIndex(l=>l.link===Y.value);return r>0?ge.value[r-1]:null}),ve=_(()=>{const r=ge.value.findIndex(l=>l.link===Y.value);return r>=0?ge.value[r+1]:null});function Ae(r=""){const l=Y.value;return l===r||r!=="/"&&l.startsWith(`${r}/`)}function un(){H.value||(H.value=!0,R.value=!R.value,window.clearTimeout(xe),xe=window.setTimeout(()=>{H.value=!1},280))}function be(r,l,p=null){var b;if(R.value&&!H.value){r.stopImmediatePropagation(),un();return}if(!((b=l.items)!=null&&b.length))return;const T=p?`${p.text}/${l.text}`:l.text;K.value={...K.value,[T]:!(K.value[T]??!0)}}function Kn(){window.location.reload()}const zn={"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"};function ae(r=""){return String(r).replace(/[&<>"']/g,l=>zn[l])}const Wn=Object.assign({"../../README.md":sl,"../../about.md":al,"../../api/enum-enhance.md":ol,"../../api/enum-i18n.md":il,"../../api/index.md":ll,"../../api/types.md":rl,"../../changelog.md":cl,"../../guide/enums.md":ul,"../../guide/faq.md":dl,"../../guide/i18n.md":ml,"../../guide/index.md":vl,"../../guide/installation.md":hl,"../../guide/lifecycle.md":fl,"../../guide/quickstart.md":pl,"../../guide/requirements.md":gl,"../../index.md":bl});function dn(r=""){return String(r).replace(/^---\r?\n[\s\S]*?\r?\n---(\r?\n|$)/,"")}function Qn(r=""){const l=r.replace(/^\.\.\/\.\.\//,"").replace(/\\/g,"/").replace(/\.md$/,"");return l==="index"||/README$/i.test(l)?"/":/\/index$/.test(l)?`/${l.replace(/\/index$/,"")}/`:`/${l}`}function Jn(r=""){const l=dn(r).match(/^\s*#\s+(.+?)\s*$/m);return l?l[1].replace(/[`*_[\]()]/g,"").trim():""}function Yn(r=""){return dn(r).replace(/```[\s\S]*?```/g," ").replace(/~~~[\s\S]*?~~~/g," ").replace(/!\[([^\]]*)\]\([^)]*\)/g,"$1").replace(/\[([^\]]+)\]\([^)]*\)/g,"$1").replace(/^\s{0,3}#{1,6}\s+/gm,"").replace(/`([^`]*)`/g,"$1").replace(/<[^>]+>/g," ").replace(/[*_>]/g,"").replace(/\s+/g," ").trim()}const Xn=Object.entries(Wn).filter(([r])=>!r.includes("/.vitepress/")&&!/\/README\.md$/i.test(r)).map(([r,l])=>{const p=Qn(r),T=Yn(l);return{text:Jn(l)||p,link:p,content:T}}).filter(r=>r.text||r.content),Zn=_(()=>Xn);function et(r="",l=""){const p=l.trim().toLowerCase(),T=p?r.toLowerCase().indexOf(p):-1,b=T>=0?Math.max(0,T-32):0,D=110,X=r.slice(b,b+D).replace(/\s+/g," ").trim();return X?`${b>0?"…":""}${X}${b+D<r.length?"…":""}`:""}function mn(r,l){const p=r.trim().toLowerCase(),T=Zn.value.filter(b=>p?b.text.toLowerCase().includes(p)||b.link.toLowerCase().includes(p)||b.content.toLowerCase().includes(p):!0).slice(0,12);l.innerHTML=T.length?T.map(b=>{const D=et(b.content,r);return`
            <a href="${ae(h(b.link))}" data-link="${ae(b.link)}"${f(b.link)}>
              <span>${ae(b.text)}</span>
              <code>${ae(b.link)}</code>
              ${D?`<small class="docs-search-summary">${ae(D)}</small>`:""}
            </a>
          `}).join(""):'<p class="docs-search-empty">没有找到匹配页面</p>'}function Ce(){A.value=Array.from(document.querySelectorAll(".docs-content-card .vp-doc h2, .docs-content-card .vp-doc h3")).map(r=>({slug:r.id,title:r.textContent.replace(/#/g,"").trim(),level:Number(r.tagName.slice(1))}))}function nt(){return document.querySelector(".docs-layout .layui-tab-item")}function vn(){const r=nt();J&&J!==r&&J.removeEventListener("scroll",oe),r&&r!==J&&r.addEventListener("scroll",oe,{passive:!0,signal:z.signal}),J=r}function oe(){const r=A.value.map(b=>document.getElementById(b.slug)).filter(b=>b);if(!r.length){C.value="";return}const l=J;if(l&&l.scrollTop+l.clientHeight>=l.scrollHeight-4){C.value=r[r.length-1].id;return}const p=l?l.getBoundingClientRect().top+100:140;let T=r[0].id;r.forEach(b=>{b.getBoundingClientRect().top<=p&&(T=b.id)}),C.value=T}function tt(r,l){var b,D;const p=document.getElementById(l);if(!p)return;r.preventDefault();const T=((D=(b=window.matchMedia)==null?void 0:b.call(window,"(prefers-reduced-motion: reduce)"))==null?void 0:D.matches)??!1;p.scrollIntoView({behavior:T?"auto":"smooth",block:"start"}),C.value=l,window.history.replaceState({...window.history.state||{}},"",`#${l}`)}async function st(){try{const r=await yt(()=>import("./layui.OS0pbhpU.js").then(l=>l.l),[]);if(j)return;if(B=window.layui||(r==null?void 0:r.default)||null,B!=null&&B.use){if(await Promise.race([new Promise(l=>B.use(["element","layer","util"],l)),new Promise(l=>{fe=window.setTimeout(l,800)})]),j)return;window.clearTimeout(fe),fe=null}}catch{j||(B=null)}}function hn(){B!=null&&B.element&&document.querySelectorAll(".mytsa-nav-tree .layui-nav-more, .mytsa-nav-tree .layui-nav-bar").forEach(r=>r.remove())}function ke(r){var p;ce&&(window.clearTimeout(ce),ce=null),(p=document.querySelector(".docs-toast"))==null||p.remove();const l=document.createElement("div");l.className="docs-toast",l.textContent=r,document.body.appendChild(l),ce=window.setTimeout(()=>{l.remove(),ce=null},1200)}function Me(r,l){const p=document.activeElement;let T=!1;const b=_e=>{T||(T=!0,(G==null?void 0:G.close)===D&&(G=null),_e&&(l==null||l()),p&&typeof p.focus=="function"&&document.contains(p)&&p.focus())},D=()=>b(!0),X=()=>b(!1);return G={type:r,close:D,end:X},{close:D,end:X}}function fn(r,l,p,T){const b=r!=null&&r.querySelector?r:r==null?void 0:r[0];b!=null&&b.querySelector(l)&&p(b,T)}function pn(r,l,p){const T=document.createElement("div");T.className="docs-fallback-overlay",T.innerHTML=r,document.body.appendChild(T);const{close:b}=Me(l,()=>T.remove());T.addEventListener("click",D=>{D.target===T&&b()},{signal:z.signal}),p(T,b)}function gn(r,l){const p=r.querySelector("#docs-search-input"),T=r.querySelector("#docs-search-results");!p||!T||(mn("",T),p.addEventListener("input",()=>mn(p.value,T),{signal:z.signal}),T.addEventListener("click",b=>{b.target.closest("a[data-link]")&&l()},{signal:z.signal}),en(()=>{document.contains(p)&&p.focus()}))}function bn(r){const l=()=>{r.querySelectorAll("[data-mode]").forEach(p=>{p.classList.toggle("layui-this",p.dataset.mode===(x.value?"dark":"light"))}),r.querySelectorAll("[data-color]").forEach(p=>{p.classList.toggle("layui-this",p.dataset.color===F.value)})};r.querySelectorAll("[data-mode]").forEach(p=>{p.addEventListener("click",()=>{p.dataset.mode==="dark"!==x.value&&on(),l()},{signal:z.signal})}),r.querySelectorAll("[data-color]").forEach(p=>{p.addEventListener("click",()=>{sn(p.dataset.color),l(),ke("已切换配色")},{signal:z.signal})}),l()}function Ne(){G&&ye();const r=`
    <div class="docs-search-layer" role="dialog" aria-modal="true" aria-label="搜索文档">
      <input id="docs-search-input" type="search" placeholder="搜索文档…" autocomplete="off" aria-label="搜索文档">
      <div id="docs-search-results" class="docs-search-results"></div>
    </div>
  `;if(B!=null&&B.layer){let l=null;B.layer.open({type:1,title:!1,closeBtn:1,shadeClose:!0,scrollbar:!1,area:["640px","auto"],content:r,success(p,T){j||(l=Me("search",()=>{var b;return(b=B==null?void 0:B.layer)==null?void 0:b.close(T)}),fn(p,"#docs-search-input",gn,l.close))},end(){l==null||l.end(),(G==null?void 0:G.type)==="search"&&!l&&(G=null)}});return}pn(r,"search",gn)}function at(){G&&ye();const l=`
    <div class="docs-settings-layer" role="dialog" aria-modal="true" aria-label="主题设置">
      <div class="docs-settings-section">
        <strong>显示模式</strong>
        <div class="docs-mode-switch">
          <button type="button" data-mode="light">
            <span class="docs-mode-chip docs-mode-light">浅色</span>
          </button>
          <button type="button" data-mode="dark">
            <span class="docs-mode-chip docs-mode-dark">深色</span>
          </button>
        </div>
      </div>
      <div class="docs-settings-section">
        <strong>主题配色</strong>
        <div class="docs-color-grid">${Fe.map(p=>`
        <button type="button" data-color="${ae(p.id)}" title="${ae(p.label)}">
          <span class="docs-color-chip${Un(p.accent)?" docs-color-chip-light":""}" style="background:${p.accent}">${ae(p.label)}</span>
        </button>
      `).join("")}</div>
      </div>
    </div>
  `;if(B!=null&&B.layer){let p=null;B.layer.open({type:1,title:!1,closeBtn:0,skin:"docs-settings-skin",area:["280px","100%"],offset:"rt",anim:"slideLeft",shadeClose:!0,scrollbar:!1,content:l,success(T,b){j||(p=Me("settings",()=>{var D;return(D=B==null?void 0:B.layer)==null?void 0:D.close(b)}),fn(T,".docs-settings-layer",bn,p.close))},end(){p==null||p.end(),(G==null?void 0:G.type)==="settings"&&!p&&(G=null)}});return}pn(l,"settings",bn)}async function ot(r){var T;if((T=navigator.clipboard)!=null&&T.writeText)try{return await navigator.clipboard.writeText(r),!0}catch{}const l=document.createElement("textarea");l.value=r,l.style.position="fixed",l.style.opacity="0",document.body.appendChild(l),l.select();const p=document.execCommand("copy");return l.remove(),p}function it(r){const l=de.get(r);l&&(window.clearTimeout(l),ue.delete(l));const p=window.setTimeout(()=>{ue.delete(p),de.delete(r),r.textContent="复制",r.disabled=!1},1500);de.set(r,p),ue.add(p)}function lt(){document.querySelectorAll('.vp-doc div[class*="language-"]').forEach(r=>{if(r.querySelector(".docs-copy-btn"))return;const l=document.createElement("button");l.type="button",l.className="docs-copy-btn",l.textContent="复制",l.setAttribute("aria-label","复制代码"),l.setAttribute("aria-live","polite"),l.addEventListener("click",async()=>{var b;const p=de.get(l);p&&(window.clearTimeout(p),ue.delete(p),de.delete(l)),l.disabled=!0;const T=((b=r.querySelector("pre code"))==null?void 0:b.innerText)??r.innerText;try{if(!await ot(T)){const X=r.querySelector(".copy");if(X)X.click();else throw new Error("copy failed")}l.textContent="已复制",ke("已复制")}catch{l.textContent="复制失败",ke("复制失败")}it(l)},{signal:z.signal}),r.appendChild(l)})}function He(){document.querySelectorAll(".vp-doc table").forEach(r=>{if(r.classList.add("layui-table"),!r.closest(".docs-table-scroll")){const l=document.createElement("div");l.className="docs-table-scroll",r.parentNode.insertBefore(l,r),l.appendChild(r)}}),lt()}function kn(r){if(r.key==="Escape"){G&&(r.preventDefault(),ye());return}const l=r.target,p=["INPUT","TEXTAREA","SELECT"].includes(l==null?void 0:l.tagName)||(l==null?void 0:l.isContentEditable);((r.ctrlKey||r.metaKey)&&r.key.toLowerCase()==="k"||r.key==="/"&&!p)&&(r.preventDefault(),Ne())}function _n(r){var D;P.value=r;const l=`[文档反馈] ${((D=a.value)==null?void 0:D.title)||Y.value}`,p=[`页面：${Y.value}`,`反馈：${r==="yes"?"yes":"no"}`,"","补充说明："].join(`
`),T=`https://github.com/initearth/think-enums/issues/new?title=${encodeURIComponent(l)}&body=${encodeURIComponent(p)}`;window.open(T,"_blank","noopener,noreferrer")||ke("请手动打开 GitHub Issues 页面提交反馈")}return te(async()=>{Fn(),window.innerWidth<=768&&(R.value=!0),vn(),He(),Ce(),oe(),window.addEventListener("scroll",oe,{passive:!0,signal:z.signal}),window.addEventListener("keydown",kn,{signal:z.signal}),await st(),!j&&(hn(),He(),Ce(),oe())}),Cn(()=>{var r;j=!0,z.abort(),ye(),Dn(),window.clearTimeout(xe),window.clearTimeout(fe),window.clearTimeout(ce),ue.forEach(l=>window.clearTimeout(l)),ue.clear(),(r=document.querySelector(".docs-toast"))==null||r.remove(),window.removeEventListener("scroll",oe),J==null||J.removeEventListener("scroll",oe),window.removeEventListener("keydown",kn)}),ne(Y,()=>{j||(P.value="",ze(()=>{j||en(()=>{j||(vn(),J&&(J.scrollTop=0),hn(),He(),Ce(),oe())})}))}),(r,l)=>{var T;const p=le("Content");return i(),u("div",{class:w(["layui-layout layui-layout-admin mytsa-admin docs-layout",{"mytsa-mini":R.value}])},[o("div",Xl,[o("ul",Zl,[o("li",er,[o("button",{type:"button",class:w(["layui-icon docs-collapse-link",R.value?"layui-icon-spread-left":"layui-icon-shrink-right"]),"aria-label":R.value?"展开左侧菜单":"折叠左侧菜单","aria-expanded":String(!R.value),onClick:un},null,10,nr)]),o("li",{class:"layui-nav-item layui-hide-xs","lay-unselect":""},[o("button",{type:"button",class:"layui-icon layui-icon-refresh-1",title:"刷新","aria-label":"刷新页面",onClick:Kn})]),o("li",{class:"layui-nav-item layui-hide-xs"},[o("button",{class:"docs-header-btn docs-search-trigger",type:"button","aria-label":"搜索文档",onClick:Ne},[...l[2]||(l[2]=[o("i",{class:"layui-icon layui-icon-search"},null,-1),o("span",null,"搜索文档",-1),o("kbd",null,"Ctrl K",-1)])])])]),o("ul",tr,[o("li",sr,[o("a",{href:h("/"),class:w({"layui-this":Y.value==="/"})},"文档首页",10,ar)]),o("li",or,[o("a",{href:h("/guide/quickstart"),class:w({"layui-this":Y.value==="/guide/quickstart"})},"快速开始",10,ir)]),o("li",lr,[o("a",{href:h("/api/"),class:w({"layui-this":Y.value.startsWith("/api/")})},"API 总览",10,rr)]),o("li",cr,[o("a",{href:h("/changelog"),class:w({"layui-this":Y.value==="/changelog"})},"版本说明",10,ur)]),o("li",dr,[o("button",{class:"docs-header-btn docs-theme-toggle",type:"button","aria-label":x.value?"切换亮色模式":"切换暗色模式",onClick:on},[o("i",{class:w(["layui-icon",x.value?"layui-icon-light":"layui-icon-moon"])},null,2)],8,mr)]),l[4]||(l[4]=o("li",{class:"layui-nav-item layui-show-sm-inline-block layui-hide-xs"},[o("a",{href:"https://github.com/initearth/think-enums",target:"_blank",rel:"noopener noreferrer","aria-label":"GitHub 仓库"},[o("svg",{viewBox:"0 0 16 16","aria-hidden":"true"},[o("path",{d:"M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82A7.6 7.6 0 0 1 8 4.92c.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A7.995 7.995 0 0 0 16 8c0-4.42-3.58-8-8-8z"})])])],-1)),o("li",{class:"layui-nav-item","lay-unselect":""},[o("button",{class:"docs-header-btn",type:"button","aria-label":"主题设置",title:"主题设置",onClick:at},[...l[3]||(l[3]=[o("i",{class:"layui-icon layui-icon-set"},null,-1)])])])])]),o("div",vr,[o("div",hr,[o("div",fr,[o("a",{href:h("/")},[o("img",{class:"logo",src:h(V.value),alt:""},null,8,gr),l[5]||(l[5]=o("span",{class:"title"},"think-enums",-1))],8,pr)]),o("div",br,[o("ul",kr,[(i(!0),u(O,null,U(ln.value,(b,D)=>{var X,_e;return i(),u("li",{key:b.text,class:w(["layui-nav-item",{"layui-nav-itemed":Gn(b),"layui-this":!((X=b.items)!=null&&X.length)&&Ae(b.link)}])},[b.link?(i(),u("a",{key:0,href:h(b.link),target:m(b.link)?"_blank":void 0,rel:m(b.link)?"noopener noreferrer":void 0,onClick:q=>be(q,b)},[o("i",{class:w(["layui-icon",cn(b.text,D)])},null,2),o("span",null,S(b.text),1)],8,_r)):(i(),u("button",{key:1,type:"button",onClick:q=>be(q,b)},[o("i",{class:w(["layui-icon",cn(b.text,D)])},null,2),o("span",null,S(b.text),1)],8,yr)),(_e=b.items)!=null&&_e.length?(i(),u("dl",$r,[(i(!0),u(O,null,U(b.items,q=>{var En,Pn;return i(),u("dd",{key:q.text,class:w({"layui-this":q.link&&Ae(q.link),"docs-nav-subitem":(En=q.items)==null?void 0:En.length,"layui-nav-itemed":jn(b,q)})},[q.link?(i(),u("a",{key:0,href:h(q.link),target:m(q.link)?"_blank":void 0,rel:m(q.link)?"noopener noreferrer":void 0,onClick:W=>be(W,q,b)},S(q.text),9,Er)):(i(),u("button",{key:1,type:"button",onClick:W=>be(W,q,b)},S(q.text),9,Pr)),(Pn=q.items)!=null&&Pn.length?(i(),u("dl",Tr,[(i(!0),u(O,null,U(q.items,W=>(i(),u("dd",{key:W.text,class:w({"layui-this":W.link&&Ae(W.link)})},[W.link?(i(),u("a",{key:0,href:h(W.link),target:m(W.link)?"_blank":void 0,rel:m(W.link)?"noopener noreferrer":void 0},S(W.text),9,Sr)):(i(),u("button",Lr,S(W.text),1))],2))),128))])):k("",!0)],2)}),128))])):k("",!0)],2)}),128))])])])]),o("div",Ir,[o("div",wr,[o("div",xr,[o("div",Vr,[o("div",Ar,[o("div",{class:w(["layui-card docs-content-card",{"docs-home-shell":L.value}])},[o("div",Cr,[l[6]||(l[6]=Q(" 文档内容 ",-1)),o("span",Mr,S(Y.value),1)]),o("div",{class:w(["layui-card-body",{"docs-home-body":L.value}])},[L.value?(i(),$(Yl,{key:0,frontmatter:c(d),base:((T=c(s))==null?void 0:T.base)||"/",logo:V.value},null,8,["frontmatter","base","logo"])):(i(),$(p,{key:1,class:"vp-doc"}))],2)],2),L.value?k("",!0):(i(),u("div",Nr,[l[10]||(l[10]=o("div",{class:"layui-card-header"}," 反馈与导航 ",-1)),o("div",Hr,[o("div",Rr,[l[7]||(l[7]=o("span",null,"这篇文章对你有帮助吗？",-1)),o("button",{class:w(["layui-btn layui-btn-sm",P.value==="yes"?"layui-btn-normal":"layui-btn-primary"]),type:"button","aria-pressed":P.value==="yes",onClick:l[0]||(l[0]=b=>_n("yes"))}," 👍 有帮助 ",10,Or),o("button",{class:w(["layui-btn layui-btn-sm",P.value==="no"?"layui-btn-normal":"layui-btn-primary"]),type:"button","aria-pressed":P.value==="no",onClick:l[1]||(l[1]=b=>_n("no"))}," 👎 需改进 ",10,Br)]),o("div",Dr,[me.value?(i(),u("a",{key:0,class:"layui-card docs-pager-card",href:h(me.value.link),target:m(me.value.link)?"_blank":void 0,rel:m(me.value.link)?"noopener noreferrer":void 0},[l[8]||(l[8]=o("span",null,"上一篇",-1)),o("strong",null,S(me.value.text),1)],8,Ur)):k("",!0),ve.value?(i(),u("a",{key:1,class:"layui-card docs-pager-card docs-pager-next",href:h(ve.value.link),target:m(ve.value.link)?"_blank":void 0,rel:m(ve.value.link)?"noopener noreferrer":void 0},[l[9]||(l[9]=o("span",null,"下一篇",-1)),o("strong",null,S(ve.value.text),1)],8,Fr)):k("",!0)])])]))]),!L.value&&A.value.length?(i(),u("aside",qr,[l[11]||(l[11]=o("div",{class:"layui-card-header"}," 本页目录 ",-1)),o("div",Gr,[o("nav",jr,[(i(!0),u(O,null,U(A.value,b=>(i(),u("a",{key:b.slug,href:"#"+b.slug,class:w({active:C.value===b.slug,"docs-toc-level-3":b.level===3}),onClick:D=>tt(D,b.slug)},S(b.title),11,Kr))),128))])])])):k("",!0)])])])])],2)}}},Qr={extends:tl,Layout:zr};export{Qr as R};
