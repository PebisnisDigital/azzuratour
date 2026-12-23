import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import { TableKit } from '@tiptap/extension-table'
import Image from '@tiptap/extension-image'
const body=document.getElementById('body'), html=document.getElementById('body_html'), shell=document.getElementById('rich-editor-shell')
if(body&&html&&shell){
 const form=body.form, title=document.getElementById('title'), slug=document.getElementById('slug'), preview=document.getElementById('slug-preview'), count=document.getElementById('rich-count'), status=document.getElementById('rich-status')
 const seoPanel=document.getElementById('content-seo-panel');
 const searchPreview=document.getElementById('search-preview');
 function renderSearchPreview(m){if(!searchPreview||!m)return;
  document.getElementById('search-result-title').textContent=m.title;
  document.getElementById('search-result-description').textContent=m.description;
  document.getElementById('search-result-url').textContent=m.canonical.replace(/^https?:\/\//i,'').replaceAll('/',' › ');
  document.getElementById('article-canonical').value=m.canonical;
  document.getElementById('seo-title-length').textContent=[...m.title].length+' karakter termasuk nama Azzura · panduan, bukan batas Google.';
  const desc=document.getElementById('description').value.trim();
  document.getElementById('seo-desc-length').textContent=[...desc].length+' karakter dari ringkasan yang ditulis · '+(m.description_generated?'fallback otomatis aktif.':'deskripsi khusus aktif.');
  document.getElementById('search-preview-fallback').textContent=m.description_generated?'Deskripsi otomatis dari isi artikel jika ringkasan kosong.':'Menggunakan meta description yang diisi admin.';
 }
 if(searchPreview)searchPreview.querySelectorAll('[data-search-mode]').forEach(b=>b.addEventListener('click',()=>{searchPreview.querySelectorAll('[data-search-mode]').forEach(x=>x.setAttribute('aria-pressed',String(x===b)));document.getElementById('search-result-preview').classList.toggle('mobile',b.dataset.searchMode==='mobile');}));
 let seoTimer,seoAbort,seoSeq=0,seoLast='',seoGroups=new Set(['Kata kunci','SEO title','Meta description']);
 function seoSchedule(){if(!seoPanel)return;clearTimeout(seoTimer);const seq=++seoSeq;if(seoAbort)seoAbort.abort();seoTimer=setTimeout(()=>seoRefresh(seq),350);}
 function seoText(tag,text,cls){const n=document.createElement(tag);n.textContent=text;if(cls)n.className=cls;return n;}
 async function seoRefresh(seq){
  const fields=['title','seo_title','description','focus_keyword','slug','body','body_html','poster_alt'],payload={};fields.forEach(k=>payload[k]=document.getElementById(k)?.value||'');payload.has_poster=seoPanel.dataset.poster==='1'||!!document.getElementById('image')?.files.length;
  const signature=JSON.stringify(payload);if(signature===seoLast)return;
  const s=document.getElementById('seo-status');s.textContent='Menganalisis…';const controller=new AbortController();seoAbort=controller;
  try{const res=await fetch('/admin/content/article/seo-score',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':form.querySelector('[name=_token]').value},body:signature,signal:controller.signal});if(!res.ok)throw Error('Analisis belum tersedia. Coba lanjut mengetik.');const result=await res.json();if(seq!==seoSeq)return;seoLast=signature;renderSearchPreview(result.preview);const score=result.score,meter=document.getElementById('seo-meter');meter.style.setProperty('--score',score??0);meter.style.setProperty('--score-color',score===null?'#a67c52':score>=80?'#398454':score>=50?'#b88720':'#ba4642');document.getElementById('seo-number').textContent=score===null?'—':String(score);document.getElementById('seo-label').textContent=result.label;s.textContent='Skor internal · bukan skor Google';
   const stats=document.getElementById('seo-stats');stats.replaceChildren(...[result.stats.words+' kata',result.stats.headings+' heading',result.stats.internal_links+' internal link',result.stats.external_links+' eksternal',result.stats.images+' gambar'].map(x=>seoText('span',x)));
   const groups=new Map();result.checks.forEach(c=>{if(!groups.has(c.group))groups.set(c.group,[]);groups.get(c.group).push(c)});const checks=document.getElementById('seo-checks');checks.replaceChildren();for(const [name,items] of groups){const d=document.createElement('details');d.open=seoGroups.has(name);const summary=seoText('summary',name);summary.append(seoText('span',items.reduce((a,c)=>a+c.earned,0)+'/'+items.reduce((a,c)=>a+c.max,0),'seo-group-score'));d.append(summary);d.addEventListener('toggle',()=>{if(d.isConnected){if(d.open)seoGroups.add(name);else seoGroups.delete(name)}});for(const c of items){const row=seoText('div','','seo-check'),full=c.earned===c.max;row.append(seoText('span',full?'✓':c.earned?'!':'×','seo-icon '+(full?'seo-good':c.earned?'seo-medium':'seo-low')));const copy=document.createElement('div');copy.append(seoText('strong',c.label+' · '+c.earned+'/'+c.max));if(!full)copy.append(seoText('p',c.tip));row.append(copy);d.append(row)}checks.append(d)}
  }catch(e){if(e.name!=='AbortError'&&seq===seoSeq)s.textContent='Analisis belum tersedia. Coba lanjut mengetik.';}
 }
 if(seoPanel){form.addEventListener('input',e=>{if(e.target.id!=='body_html')seoSchedule()});form.addEventListener('change',seoSchedule);}
 const normalize=s=>s.normalize('NFKD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,150)
 let slugEdited=!!slug.value
 title.addEventListener('input',()=>{if(!slug.readOnly&&!slugEdited)slug.value=normalize(title.value);preview.textContent=slug.value||'...'})
 slug.addEventListener('input',()=>{slugEdited=true;preview.textContent=slug.value||'...'})
 slug.addEventListener('blur',()=>{if(!slug.readOnly)slug.value=normalize(slug.value);preview.textContent=slug.value||'...'})
 const escaped=document.createElement('div');escaped.textContent=body.value
 const initial=html.value||escaped.innerHTML.split(/\r?\n/).map(line=>'<p>'+line+'</p>').join('')
 const validLink=u=>!(/[\x00-\x20\x7f\\]/.test(u))&&(/^(\/(?!\/)|https?:\/\/[^/]+|#[A-Za-z0-9_-]+$)/i.test(u))
 const buttons=[...shell.querySelectorAll('[data-rich]')]
 let editor
 function sync(){if(!editor)return;const text=editor.getText({blockSeparator:'\n'});body.value=text;html.value=editor.getHTML();seoSchedule();count.textContent=(text.trim()?text.trim().split(/\s+/).length:0)+' kata · '+text.length+' karakter';buttons.forEach(b=>{const c=b.dataset.rich;const levels={h2:2,h3:3,h4:4};b.setAttribute('aria-pressed',String(levels[c]?editor.isActive('heading',{level:levels[c]}):editor.isActive(c)));if(['addRow','addColumn','deleteRow','deleteColumn','deleteTable'].includes(c))b.disabled=!editor.isActive('table');});}
 editor=new Editor({element:document.getElementById('rich-surface'),extensions:[StarterKit.configure({heading:{levels:[2,3,4]},link:{openOnClick:false,autolink:false,linkOnPaste:false,isAllowedUri:(u)=>validLink(u)}}),TableKit.configure({table:{resizable:false}}),Image.configure({allowBase64:false})],content:initial,editorProps:{attributes:{'aria-label':'Isi artikel','role':'textbox','aria-multiline':'true'}},onUpdate:sync,onSelectionUpdate:sync})
 body.required=false;body.hidden=true;html.disabled=false;shell.hidden=false;sync()
 let selection=null
 const linkDialog=document.getElementById('rich-link-dialog'), imageDialog=document.getElementById('rich-image-dialog')
 function remember(){selection={from:editor.state.selection.from,to:editor.state.selection.to}}
 function chain(){let c=editor.chain().focus();if(selection)c=c.setTextSelection(selection);return c}
 buttons.forEach(b=>{b.addEventListener('mousedown',e=>e.preventDefault());b.addEventListener('click',()=>{const cmd=b.dataset.rich,c=editor.chain().focus();switch(cmd){
 case 'paragraph':c.setParagraph().run();break
 case 'h2':case 'h3':case 'h4':c.toggleHeading({level:Number(cmd[1])}).run();break
 case 'bold':c.toggleBold().run();break
 case 'italic':c.toggleItalic().run();break
 case 'underline':c.toggleUnderline().run();break
 case 'bulletList':c.toggleBulletList().run();break
 case 'orderedList':c.toggleOrderedList().run();break
 case 'blockquote':c.toggleBlockquote().run();break
 case 'link':remember();document.getElementById('rich-link-url').value=editor.getAttributes('link').href||'';document.getElementById('rich-link-error').textContent='';linkDialog.showModal();break
 case 'unlink':c.extendMarkRange('link').unsetLink().run();break
 case 'image':remember();document.getElementById('rich-image-file').value='';document.getElementById('rich-image-alt').value='';document.getElementById('rich-image-error').textContent='';imageDialog.showModal();break
 case 'table':c.insertTable({rows:3,cols:3,withHeaderRow:true}).run();break
 case 'addRow':c.addRowAfter().run();break
 case 'addColumn':c.addColumnAfter().run();break
 case 'deleteRow':c.deleteRow().run();break
 case 'deleteColumn':c.deleteColumn().run();break
 case 'deleteTable':c.deleteTable().run();break
 case 'undo':c.undo().run();break
 case 'redo':c.redo().run();break
 }sync()})})
 document.querySelectorAll('[data-rich-close]').forEach(b=>b.addEventListener('click',()=>b.closest('dialog').close()))
 document.getElementById('rich-link-apply').addEventListener('click',()=>{const u=document.getElementById('rich-link-url').value.trim();if(!validLink(u)){document.getElementById('rich-link-error').textContent='Masukkan URL HTTPS, HTTP atau alamat internal yang valid.';return}linkDialog.close();const c=chain();if(selection.from===selection.to&&!editor.isActive('link'))c.insertContent({type:'text',text:u,marks:[{type:'link',attrs:{href:u}}]}).run();else c.extendMarkRange('link').setLink({href:u}).run();selection=null;sync()})
 const upload=document.getElementById('rich-image-apply')
 upload.addEventListener('click',async()=>{const file=document.getElementById('rich-image-file').files[0],alt=document.getElementById('rich-image-alt').value.trim(),err=document.getElementById('rich-image-error');if(!file||file.size>3*1024*1024){err.textContent='Pilih gambar maksimal 3 MB.';return}if(!alt){err.textContent='Isi deskripsi gambar.';return}upload.disabled=true;err.textContent='Mengunggah...';try{const data=new FormData();data.append('image',file);data.append('_token',form.querySelector('[name=_token]').value);const res=await fetch('/admin/content/article/image',{method:'POST',body:data,headers:{Accept:'application/json'}});if(res.status===422)throw Error('Pilih file JPG, PNG, WebP, atau AVIF yang valid, maksimal 3 MB.');if(!res.ok)throw Error('Gagal mengunggah gambar. Periksa ukuran, format dan sesi login.');const result=await res.json();if(!/^\/images\/[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp|avif)$/i.test(result.url))throw Error('Respons gambar tidak valid.');imageDialog.close();chain().setImage({src:result.url,alt}).run();selection=null;sync();}catch(e){err.textContent=e.message}finally{upload.disabled=false}})
 form.addEventListener('submit',e=>{sync();if(!body.value.trim()||body.value.length>30000){e.preventDefault();status.textContent='Isi artikel wajib diisi dan maksimal 30.000 karakter.';editor.commands.focus()}})
}
