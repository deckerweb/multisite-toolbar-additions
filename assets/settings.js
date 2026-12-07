/* Progressive enhancement: all controls remain usable without JavaScript. */
(() => {
	const position = document.getElementById('mstba-position');
	const layout = document.getElementById('mstba-layout');
	const refresh = () => {
		document.getElementById('mstba-row-anchor').hidden = !['before', 'after'].includes(position.value);
		document.getElementById('mstba-row-label').hidden = layout.value !== 'grouped';
	};
	if (position && layout) {
		position.addEventListener('change', refresh);
		layout.addEventListener('change', refresh);
		refresh();
	}
})();

/* Read-only preview; the server validates the same settings without persisting them. */
(() => {
 'use strict';
 const config = window.mstbaMenuPreview, panel = document.getElementById('mstba-preview');
 const form = document.querySelector('form input[name="action"][value="mstba_save"]')?.form;
 if (!config || !panel || !form) return;
 const status = document.getElementById('mstba-preview-status'), content = document.getElementById('mstba-preview-content');
 const anchorStatus = document.getElementById('mstba-anchor-status');
 const anchors = value => {
  const missing = ['before','after'].includes(value.position) && !document.getElementById('wp-admin-bar-' + value.anchor);
  anchorStatus.textContent = missing ? config.labels.anchor : '';
 };
 anchors(window.mstbaSavedPreview || {});
 let timer = null, controller = null, revision = 0;
 const element = (tag, text) => { const node = document.createElement(tag); if (text !== undefined) node.textContent = text; return node; };
 const update = async () => {
  const current = revision;
  if (!window.fetch || !window.AbortController || !window.FormData) return;
  controller = new AbortController(); const active = controller;
  panel.setAttribute('aria-busy', 'true'); status.textContent = config.labels.busy;
  const data = new FormData(form); data.set('action', 'mstba_menu_preview'); data.set('nonce', config.nonce);
  const timeout = setTimeout(() => active.abort(), 15000);
  try {
   const response = await fetch(config.url, {method:'POST', credentials:'same-origin', body:data, signal:active.signal});
   const payload = await response.json();
   if (current !== revision) return;
   if (!response.ok || !payload.success) { status.textContent = payload.data?.message || config.labels.error; return; }
   const result = payload.data;
   if (!Array.isArray(result.rows) || result.rows.length > 200 || !Array.isArray(result.warnings) || !result.summary) throw new Error('preview');
   const fragment = document.createDocumentFragment();
   fragment.append(element('h3',config.labels.preview));
   const model = element('div'); model.className = 'mstba-toolbar-model' + (result.position === 'right' ? ' mstba-model-right' : '');
   const mainLabel = (tag,text,decorate) => {
    const node=element(tag);
    if(decorate && ['both','icon'].includes(result.mainDisplay) && config.icons?.[result.mainIcon]){
     const svg=document.createElementNS('http://www.w3.org/2000/svg','svg'),path=document.createElementNS('http://www.w3.org/2000/svg','path');
     for(const [key,value] of Object.entries({class:'mstba-main-icon',width:'20',height:'20',viewBox:'0 0 24 24',fill:'none',stroke:'currentColor','stroke-width':'1.7','stroke-linecap':'round','stroke-linejoin':'round','aria-hidden':'true',focusable:'false'}))svg.setAttribute(key,value);
     path.setAttribute('d',config.icons[result.mainIcon]);svg.append(path);const label=element('span',text);label.className=result.mainDisplay==='icon'?'screen-reader-text':'mstba-main-label';node.append(svg,label);node.title=text;
    }else{node.textContent=text;}return node;
   };
   const note = element('p',config.labels.model); note.className = 'mstba-model-note'; model.append(note);
   let host = model;
   if (result.group) { const group = element('details'); group.className = 'mstba-model-group'; group.open = true; group.append(mainLabel('summary',result.group,result.iconTarget==='group')); model.append(group); host = group; }
   const tree = element('ul'); tree.className = 'mstba-preview-tree' + (result.group ? '' : ' mstba-model-roots'); host.append(tree);
   const lists = [tree];
   result.rows.forEach((row,index) => {
    const depth = Math.max(0,Math.min(200,Number(row.depth)||0));
    while (lists.length > depth + 1) lists.pop();
    const li = element('li'); li.classList.add('mstba-level-'+String(Math.min(4,depth))); (lists[depth] || tree).append(li);
    const label = mainLabel(index + 1 < result.rows.length && result.rows[index+1].depth > depth ? 'summary' : 'span',row.title,result.iconTarget==='root'&&depth===0);
    const level = element('span',' · ' + config.labels.level.replace('%d',String(depth))); level.className = 'screen-reader-text'; label.append(level);
    if (label.tagName === 'SUMMARY') { const details = element('details'); details.open = true; const children = element('ul'); details.append(label,children); li.append(details); lists[depth+1] = children; }
    else { label.className = 'mstba-model-label'; li.append(label); }
   });
   fragment.append(model);
   const warnings = element('ul'); warnings.className = 'mstba-preview-warnings';
   for (const warning of result.warnings) warnings.append(element('li',warning)); fragment.append(warnings);
   fragment.append(element('h3',config.labels.summary));
   const summary = element('dl'); summary.className = 'mstba-summary';
   for (const [key,value] of Object.entries(result.summary)) summary.append(element('dt',key),element('dd',value));
   fragment.append(summary); content.replaceChildren(fragment); anchors(result); status.textContent = config.labels.draft;
  } catch (_) { if (current === revision) status.textContent = config.labels.error; }
  finally { clearTimeout(timeout); if (current === revision) panel.removeAttribute('aria-busy'); }
 };
 const schedule = () => {
  revision++; controller?.abort(); clearTimeout(timer); panel.removeAttribute('aria-busy');
  status.textContent = config.labels.draft; timer = setTimeout(update, 300);
 };
 const keys = ['enabled','menu_id','source_site','context','audience','position','anchor','child_depth','layout','menu_type','menu_display','menu_icon','label','plugin_zip_submenu','theme_zip_submenu','new_plugins','new_themes'];
 form.addEventListener('input',event => { if ((keys.some(key => event.target.name === 'mstba[' + key + ']') || event.target.name?.startsWith('mstba[integration_choices]['))) schedule(); });
 form.addEventListener('change',event => { if ((keys.some(key => event.target.name === 'mstba[' + key + ']') || event.target.name?.startsWith('mstba[integration_choices]['))) schedule(); });
 form.addEventListener('reset',event => queueMicrotask(() => { if (!event.defaultPrevented) schedule(); }));
 form.addEventListener('submit', () => { revision++; controller?.abort(); clearTimeout(timer); });
})();

/* Brand Admin Schemes save-bar pattern: visible status, safe reload and leave warning. */
(() => {
 'use strict';
 const form = document.getElementById('mstba-settings-form'), bar = document.querySelector('.mstba-sticky-save');
 const config = window.mstbaMenuPreview;
 if (!form || !bar || !config) return;
 const status = document.getElementById('mstba-unsaved-status'), reload = document.getElementById('mstba-reload');
 const values = () => JSON.stringify([...new FormData(form).entries()].filter(([key])=>key.startsWith('mstba[')));
 const baseline = values(); let allowNavigation = false;
 const dirty = () => form.dataset.sourceChanged === '1' || values() !== baseline;
 const refresh = () => { const changed = dirty(); bar.classList.toggle('is-dirty',changed); status.textContent = changed ? config.labels.unsaved : config.labels.saved; };
 form.addEventListener('input',refresh); form.addEventListener('change',refresh);
 form.addEventListener('reset',event => queueMicrotask(()=>{if(!event.defaultPrevented)refresh();}));
 form.addEventListener('submit',event => { if (!event.defaultPrevented) allowNavigation = true; });
 window.addEventListener('beforeunload',event=>{if(!allowNavigation && dirty()){event.preventDefault();event.returnValue='';}});
 reload.hidden = false;
 reload.addEventListener('click',()=>{if(dirty() && !window.confirm(config.labels.discard))return;allowNavigation=true;window.location.reload();});
 refresh();
})();

/* Original tools icons and label: local preview, no requests or settings writes. */
(() => {
 const position = document.getElementById('mstba-admin_tools_position');
 const icon = document.getElementById('mstba-admin_tools_icon');
 const label = document.getElementById('mstba-admin_tools_label');
 const sample = document.getElementById('mstba-tools-sample-label');
 if (!position || !icon || !label || !sample) return;
 const refresh = () => {
  document.getElementById('mstba-row-admin_tools_icon').hidden = position.value !== 'right';
  document.querySelectorAll('[data-mstba-tools-icon]').forEach(node => { node.hidden = node.dataset.mstbaToolsIcon !== icon.value; });
  sample.textContent = label.value.trim() || sample.dataset.default;
 };
 position.addEventListener('change', refresh);
 icon.addEventListener('change', refresh);
 label.addEventListener('input', refresh);
 refresh();
})();

/* One explicit creation request; preserve the surrounding unsaved settings. */
(() => {
 'use strict';
 const config=window.mstbaNavigationCreate,button=document.getElementById('mstba-navigation-create');
 if(!config||!button||!window.fetch)return;
 const container=button.closest('[data-source]'),input=document.getElementById('mstba-navigation-name'),status=document.getElementById('mstba-navigation-create-status'),select=document.getElementById('mstba-menu_id');
 let busy=false;
 const refresh=()=>{button.disabled=busy||!input.value.trim();};
 input.addEventListener('input',refresh);refresh();
 input.addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();if(!button.disabled)button.click();}});
 button.addEventListener('click',async()=>{
  if(busy||!input.value.trim())return;
  busy=true;refresh();input.readOnly=true;status.textContent=config.busy;
  const data=new FormData();data.set('action','mstba_create_navigation');data.set('nonce',config.nonce);data.set('source',container.dataset.source);data.set('name',input.value);
  try{
   const response=await fetch(config.url,{method:'POST',credentials:'same-origin',body:data});const payload=await response.json();
   if(!response.ok||!payload.success)throw new Error(payload.data?.message||config.error);
   const menu=payload.data;if(!Number.isInteger(menu.id)||menu.id<1||typeof menu.name!=='string')throw new Error(config.error);
   const value='block:'+menu.id;select.add(new Option(config.prefix+menu.name,value));select.value=value;select.dispatchEvent(new Event('change',{bubbles:true}));
   status.textContent=config.created;
   if(typeof menu.edit_url==='string'&&['http:','https:'].includes(new URL(menu.edit_url,location.href).protocol)){const link=document.createElement('a');link.href=menu.edit_url;link.textContent=config.edit;status.append(document.createTextNode(' '),link);}
   input.value='';
  }catch(error){status.textContent=error.message||config.error;}
  finally{busy=false;input.readOnly=false;refresh();}
 });
})();

/* Icon choices are relevant only when the main entry includes an icon. */
(() => {
 const display=document.getElementById('mstba-menu_display'),row=document.getElementById('mstba-row-menu_icon');
 if(!display||!row)return;
 const refresh=()=>{row.hidden=display.value==='text';};display.addEventListener('change',refresh);refresh();
})();
