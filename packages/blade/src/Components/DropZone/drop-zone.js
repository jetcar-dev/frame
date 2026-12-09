(() => {
  const selector = '[data-slot="drop-zone"]';
  const instances = new WeakMap();
  const rows = new WeakMap();
  const layoutAnimations = new WeakMap();
  let keyboard = false;
  let serial = 0;
  // Sampled spring motion: entry stiffness 500/damping 25, layout 400ms/bounce .15.
  const entrySamples = [-8,-7.816429,-7.329103,-6.626682,-5.78769,-4.879301,-3.956884,-3.06418,-2.233947,-1.488941,-0.843133,-0.303033,0.130948,0.463164,0.701489,0.856192,0.938954,0.962043,0.93764,0.877327,0.791704,0.690141,0.580639,0.469778,0.362742,0];
  const entryFrames = entrySamples.map((value,index)=>({offset:index/(entrySamples.length-1),transform:`translateY(${value}px)`}));
  const layoutEasing = 'linear(0,0.020861,0.073766,0.146741,0.230719,0.319002,0.406792,0.490789,0.568863,0.639775,0.702949,0.758291,0.806044,0.846675,0.880787,0.90905,0.932161,0.950802,0.965621,0.977215,0.986125,0.992828,0.997744,1.00123,1.003592,1.005083,1.005914,1.006256,1.006246,1.005994,1.005584,1.005081,1.004534,1.003978,1.003437,1.002928,1.002461,1.002041,1.001671,1.00135,1)';
  const own = (root, query) => [...root.querySelectorAll(query)].filter(el => el.closest(selector) === root);
  const reduced = el => matchMedia('(prefers-reduced-motion: reduce)').matches || el.closest('[data-reduce-motion="true"]');
  const formatSize = bytes => bytes < 1024 ? `${bytes} B` : bytes < 1048576 ? `${Math.round(bytes / 1024)} KB` : `${(bytes / 1048576).toFixed(1)} MB`;
  const identity = f => JSON.stringify([f.name, f.size, f.type, f.lastModified]);
  const colors = {pdf:'red',doc:'blue',docx:'blue',txt:'gray',csv:'green',xls:'green',xlsx:'green',png:'green',jpg:'blue',jpeg:'blue',gif:'green',webp:'green',svg:'green',mp4:'purple',mov:'purple',fig:'purple',json:'orange',ts:'blue',tsx:'blue',zip:'orange'};

  function emit(root, type, detail) {
    const event = new CustomEvent(type, {bubbles:true, cancelable:true, detail});
    root.dispatchEvent(event);
    return event;
  }
  function fileList(files) {
    const transfer = new DataTransfer();
    files.forEach(file => transfer.items.add(file));
    return transfer.files;
  }
  function accepts(file, accept) {
    if (!accept.trim()) return true;
    return accept.split(',').some(rule => {
      rule = rule.trim().toLowerCase();
      const name = file.name.toLowerCase(), type = file.type.toLowerCase();
      if (!rule) return false;
      if (rule.startsWith('.')) return name.endsWith(rule);
      return rule.endsWith('/*') ? type.startsWith(rule.slice(0,-1)) : type === rule;
    });
  }
  function animateLayout(root, before) {
    if (reduced(root)) return;
    own(root, '[data-slot="drop-zone-file-item"]:not([data-exiting])').forEach(el => {
      const old = before.get(el);
      if (!old) return;
      layoutAnimations.get(el)?.cancel();
      const current = el.getBoundingClientRect();
      const distance = old.top + old.height / 2 - current.top - current.height / 2, scale = old.height / current.height;
      if (Math.abs(distance) > .5 || Math.abs(scale - 1) > .005) {
        const animation = el.animate([{transform:`translateY(${distance}px) scaleY(${scale})`},{transform:'none'}], {duration:400,easing:layoutEasing});
        layoutAnimations.set(el,animation);
      }
    });
  }
  function positions(root) { return new Map(own(root,'[data-slot="drop-zone-file-item"]').map(el => [el,el.getBoundingClientRect()])); }
  function updateList(state) {
    if (state.list) state.list.hidden = !state.list.children.length;
  }
  function removeRow(state, row, animate = true) {
    if (row.hasAttribute('data-exiting')) return;
    rows.get(row)?.xhr?.abort();
    const opacity = getComputedStyle(row).opacity;
    row.dataset.exiting = 'true';
    row.inert = true;
    const finish = () => {
      const before = positions(state.root);
      row.remove();
      updateList(state);
      if(animate)animateLayout(state.root,before);
    };
    if (!animate || reduced(row)) return finish();
    // Retain the last transparent frame until removal, including interrupted entry.
    row.animate([{opacity},{opacity:0}],{duration:200,easing:'ease-out',fill:'forwards'}).finished.then(finish,finish);
  }
  function bindRow(state, row) {
    if (rows.has(row)) return;
    const data = {file:null,status:row.dataset.status || '',progress:Number(row.querySelector('[role="progressbar"]')?.getAttribute('aria-valuenow')) || 0,error:'',attempted:false};
    rows.set(row,data);
    Object.defineProperties(row, {
      file:{get:()=>data.file},
      status:{get:()=>data.status,set:value=>{
        if (!['','uploading','complete','failed'].includes(value)) throw new TypeError('Invalid Drop Zone file status.');
        if(data.status===value && (value!=='complete' || data.progress===100))return;
        const before=positions(state.root);
        data.status = value;
        if (value) row.dataset.status = value; else delete row.dataset.status;
        const retry = row.querySelector('[data-slot="drop-zone-file-retry-trigger"],[data-drop-zone-retry]');
        if (retry) retry.hidden = value !== 'failed';
        const progress = row.querySelector('[data-slot="drop-zone-file-progress"]');
        if (progress) progress.hidden = state.list?.dataset.showProgress === 'false' || value === 'failed' || (value === 'complete' && state.list?.dataset.progressLabel !== 'status');
        if (value === 'complete') row.progress = 100;
        renderMeta(state,row,data);
        if(row.isConnected)animateLayout(state.root,before);
      }},
      progress:{get:()=>data.progress,set:value=>{
        const number = Number(value);
        if (!Number.isFinite(number)) throw new TypeError('Drop Zone progress must be finite.');
        data.progress = Math.min(100,Math.max(0,number));
        const progress = row.querySelector('[data-slot="drop-zone-file-progress"]');
        if (progress) {progress.style.setProperty('--progress-bar-percentage',`${data.progress}%`);progress.setAttribute('aria-valuenow',String(data.progress));progress.setAttribute('aria-valuetext',`${Math.round(data.progress)}%`);}
        renderMeta(state,row,data);
      }},
      error:{get:()=>data.error,set:value=>{data.error=String(value ?? '');renderMeta(state,row,data);}},
    });
  }
  function renderMeta(state,row,data) {
    const meta = row.querySelector('[data-slot="drop-zone-file-meta"]');
    const custom = row.querySelector('[data-drop-zone-state]');
    if (!meta || (!data.file && !custom)) return;
    const label = state.list?.dataset.progressLabel || 'percent';
    let status = (custom || meta).querySelector(':scope > .jds-drop-zone__file-status');
    if(!status){
      status=state.root.querySelector('template[data-drop-zone-status-template]')?.content.firstElementChild?.cloneNode(true);
      if(!status)return;
      if(custom){
        if(custom.dataset.dropZoneState!=='compact')status.querySelector('[data-drop-zone-separator]').remove();
        custom.replaceChildren(status);
      }else meta.replaceChildren(document.createTextNode(formatSize(data.file.size)),status);
    }
    if (!status) return;
    const failed = data.status === 'failed', complete = data.status === 'complete';
    const text = status.querySelector('[data-drop-zone-status-text]');
    const value = failed ? (data.error || 'Failed') : label === 'status' ? (complete ? 'Complete' : 'Uploading...') : `${Math.round(data.progress)}%`;
    if(text.textContent!==value)text.textContent=value;
    text.toggleAttribute('data-drop-zone-percent',label==='percent' && !custom);
    status.querySelector('[data-drop-zone-success]').toggleAttribute('hidden', !complete || (label !== 'status' && !custom));
    status.querySelector('[data-drop-zone-failed]').toggleAttribute('hidden', !failed);
    status.querySelector('[data-drop-zone-uploading]').toggleAttribute('hidden', !custom || label !== 'percent' || data.status !== 'uploading');
    status.hidden = label==='none' && !failed;
    if (custom) {
      custom.hidden = failed && custom.dataset.dropZoneState === 'compact';
      row.querySelector('[data-demo-error]')?.toggleAttribute('hidden',!failed);
    }
  }
  function appendRow(state,file) {
    if (!state.list) return null;
    const template = state.root.querySelector('template[data-drop-zone-item-template]');
    const row = template?.content.firstElementChild?.cloneNode(true);
    if (!row) return null;
    row.dataset.dropZoneAutoItem = 'true';
    bindRow(state,row);
    const data = rows.get(row);
    data.file = file;
    const name = row.querySelector('[data-slot="drop-zone-file-name"]');
    if (name) {name.textContent = file.name;name.title = file.name;}
    const badge = row.querySelector('[data-slot="drop-zone-file-format-icon-badge"]');
    const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
    if (badge) {badge.textContent=extension.toUpperCase();badge.dataset.color=colors[extension] || 'gray';badge.hidden=!extension;}
    row.querySelector('[data-slot="drop-zone-file-remove-trigger"]')?.setAttribute('aria-label',`Remove ${file.name}`);
    renderMeta(state,row,data);
    const progress = row.querySelector('[data-slot="drop-zone-file-progress"]');
    if (progress) progress.hidden = state.list.dataset.showProgress === 'false';
    state.list.hidden = false;
    state.list.append(row);
    return row;
  }
  function enterRow(row) {
    if (!reduced(row)) {
      row.animate([{opacity:0},{opacity:1}],{duration:300,easing:'ease-out'});
      row.animate(entryFrames,{duration:250,easing:'linear'});
    }
  }
  function syncFiles(state, files, animate = true) {
    const before = positions(state.root);
    state.files = files;
    state.requests.forEach((request,file)=>{if(!files.includes(file)){request.xhr?.abort();state.requests.delete(file);}});
    state.input.files = fileList(files);
    const existing = own(state.root,'[data-drop-zone-auto-item]');
    existing.forEach(row => {if (!files.includes(rows.get(row)?.file)) removeRow(state,row,animate);});
    const shown = new Set(existing.filter(row=>!row.hasAttribute('data-exiting')).map(row=>rows.get(row)?.file));
    const added = files.filter(file=>!shown.has(file)).map(file=>appendRow(state,file)).filter(Boolean);
    // Keep exiting rows in place and leave unchanged siblings attached.
    const active = own(state.root,'[data-drop-zone-auto-item]:not([data-exiting])');
    let cursor=state.list?.firstElementChild;
    files.forEach(file=>{
      const row=active.find(row=>rows.get(row)?.file===file);
      if(!row)return;
      while(cursor?.hasAttribute('data-exiting'))cursor=cursor.nextElementSibling;
      if(row===cursor)cursor=cursor.nextElementSibling;
      else state.list.insertBefore(row,cursor || null);
    });
    updateList(state);
    syncDisabled(state);
    if (animate) animateLayout(state.root,before);
    if (animate) added.forEach(enterRow);
  }
  function errors(state,rejected) {
    state.rejected = rejected;
    const target = state.root.querySelector('[data-drop-zone-error]');
    if (target) {target.textContent=rejected.map(r=>r.message).join(' ');target.hidden=!rejected.length;}
    state.input.setCustomValidity(rejected.length && !state.files.length ? rejected[0].message : '');
    state.areas.forEach(area=>{
      if (rejected.length) area.setAttribute('aria-invalid','true');else area.removeAttribute('aria-invalid');
    });
    if (rejected.length) emit(state.root,'reject',{rejections:[...rejected]});
  }
  function choose(state,incoming,{append=state.input.multiple,notify=true,programmatic=false,rejections=[]}={}) {
    if (state.input.disabled && !programmatic) return;
    const previous = append ? [...state.files] : [];
    const selected = [];
    const known = new Set(previous.map(identity));
    const rejected = [...rejections];
    for (const file of incoming) {
      if (!(file instanceof File)) throw new TypeError('Drop Zone files must contain File objects.');
      let code;
      if (!accepts(file,state.input.accept)) code='file-type';
      else if (Number(state.root.dataset.maxSize) > 0 && file.size > Number(state.root.dataset.maxSize)) code='file-size';
      else if (!state.input.multiple && selected.length) code='file-count';
      if (code) {
        const reason = code==='file-type'?'허용되지 않는 파일 형식입니다.':code==='file-size'?'최대 파일 크기를 초과했습니다.':'파일은 하나만 선택할 수 있습니다.';
        rejected.push({file,code,message:`${file.name}: ${reason}`});
      } else if (!known.has(identity(file))) {selected.push(file);known.add(identity(file));}
    }
    if(state.list?.dataset.newFiles==='last')selected.unshift(...previous);else selected.push(...previous);
    syncFiles(state,selected);
    errors(state,rejected);
    const announcement=state.root.querySelector('[data-drop-zone-announcement]');
    if(announcement) announcement.textContent=`파일 ${selected.length}개가 선택되었습니다.`;
    if(notify){state.input.dispatchEvent(new Event('input',{bubbles:true}));state.input.dispatchEvent(new Event('change',{bubbles:true}));}
  }
  function syncDisabled(state) {
    const disabled=state.input.disabled;
    state.disabledButtons ??= new WeakMap();
    own(state.root,'[data-slot="drop-zone-file-remove-trigger"],[data-slot="drop-zone-file-retry-trigger"],[data-drop-zone-retry]').forEach(button=>{
      if(!state.disabledButtons.has(button))state.disabledButtons.set(button,button.disabled);
      const blocked=disabled||state.disabledButtons.get(button);
      if(button.disabled!==blocked)button.disabled=blocked;
    });
    state.areas.forEach(area=>{
      const blocked=disabled || area.dataset.dropZoneDisabled==='true';
      if(blocked)area.dataset.disabled='true';else delete area.dataset.disabled;
      area.querySelectorAll('[data-drop-zone-focus],[data-slot="drop-zone-trigger"],[data-drop-zone-browse]').forEach(button=>{const buttonBlocked=blocked||button.dataset.dropZoneDisabled==='true';if(button.disabled!==buttonBlocked)button.disabled=buttonBlocked;});
      if(blocked)delete area.dataset.dropTarget;
    });
  }
  function uploadFile(state,file,url,options,retry=false) {
    const previous=state.requests.get(file);
    if(previous && !retry)return previous.promise;
    const item=own(state.root,'[data-drop-zone-auto-item]:not([data-exiting])').find(row=>row.file===file);
    const xhr=new XMLHttpRequest();
    const request={xhr,url,options,promise:null};
    state.requests.set(file,request);
    request.promise=new Promise(resolve=>{
      let settled=false;
      const finish=(status,error='')=>{
        if(settled)return;
        settled=true;
        let response=xhr.responseText;
        try{response=JSON.parse(response);}catch{/* A response need not be JSON. */}
        if(status==='failed' && response && typeof response==='object' && typeof response.message==='string')error=response.message;
        if(item && !item.hasAttribute('data-exiting')){
          item.error=error;
          item.status=status==='aborted'?'':status;
          if(status==='aborted')item.progress=0;
        }
        request.result={file,status,response,statusCode:xhr.status,error};
        const announcement=state.root.querySelector('[data-drop-zone-announcement]');
        if(announcement && status!=='aborted')announcement.textContent=`${file.name}: ${status==='complete'?'업로드가 완료되었습니다.':error}`;
        resolve(request.result);
      };
      xhr.upload.onprogress=event=>{if(item && event.lengthComputable)item.progress=event.loaded/event.total*100;};
      xhr.onload=()=>finish(xhr.status>=200 && xhr.status<300?'complete':'failed',`업로드에 실패했습니다. (${xhr.status})`);
      xhr.onerror=()=>finish('failed','네트워크 연결을 확인해 주세요.');
      xhr.ontimeout=()=>finish('failed','업로드 시간이 초과되었습니다.');
      xhr.onabort=()=>finish('aborted');
      if(item){rows.get(item).xhr=xhr;item.error='';item.progress=0;item.status='uploading';}
      try{
        xhr.open(options.method || 'POST',url);
        xhr.withCredentials=Boolean(options.withCredentials);
        xhr.timeout=options.timeout || 0;
        const headers=new Headers(options.headers);
        const csrf=document.querySelector('meta[name="csrf-token"]')?.content;
        if(csrf && new URL(url,document.baseURI).origin===location.origin && !headers.has('X-CSRF-TOKEN'))headers.set('X-CSRF-TOKEN',csrf);
        // The browser supplies the multipart boundary for FormData.
        headers.delete('Content-Type');
        headers.forEach((value,name)=>xhr.setRequestHeader(name,value));
        const body=new FormData();
        const entries=options.data instanceof FormData?options.data.entries():Object.entries(options.data || {});
        for(const [name,value] of entries)body.append(name,value);
        body.append(options.fieldName || state.input.name || 'file',file);
        xhr.send(body);
      }catch(error){finish('failed',error.message);}
    });
    return request.promise;
  }
  function init(root) {
    if(instances.has(root)) return instances.get(root);
    const input=own(root,'input[data-slot="drop-zone-input"]')[0];
    if(!input) return null;
    const state={root,input,list:own(root,'[data-slot="drop-zone-file-list"]')[0],areas:own(root,'[data-slot="drop-zone-area"]'),files:[...input.files],requests:new Map(),rejected:[],depth:new Map(),notifying:false};
    instances.set(root,state);
    // Expose native-like properties on the root identified by the caller's ID.
    Object.defineProperties(root,{
      files:{get:()=>input.files,set:files=>choose(state,[...files],{append:false,notify:false,programmatic:true})},
      items:{get:()=>own(root,'[data-slot="drop-zone-file-item"]:not([data-exiting])')},
      rejections:{get:()=>[...state.rejected]},
      value:{get:()=>input.value,set:value=>{if(value!=='')throw new DOMException('Only an empty value can be assigned to a file input.','InvalidStateError');syncFiles(state,[],false);errors(state,[]);}},
      disabled:{get:()=>input.disabled,set:value=>{input.disabled=Boolean(value);syncDisabled(state);}},
      accept:{get:()=>input.accept,set:value=>input.accept=String(value)},
      multiple:{get:()=>input.multiple,set:value=>{input.multiple=Boolean(value);if(!input.multiple&&state.files.length>1)syncFiles(state,state.files.slice(0,1));}},
      required:{get:()=>input.required,set:value=>input.required=Boolean(value)},
      showPicker:{value:()=>{if(!input.disabled)input.click();}},
      upload:{value:(url,options={})=>{
        if(typeof url!=='string' || !url.trim())throw new TypeError('Drop Zone upload requires a URL.');
        if(!options || typeof options!=='object')throw new TypeError('Drop Zone upload options must be an object.');
        return Promise.all(input.disabled?[]:state.files.map(file=>uploadFile(state,file,url,options)));
      }},
      checkValidity:{value:()=>{state.checking=true;try{return input.checkValidity();}finally{state.checking=false;}}},
      reportValidity:{value:()=>{const valid=input.checkValidity();if(!valid)state.areas[0]?.querySelector('[data-drop-zone-focus]')?.focus();return valid;}},
    });
    const error=root.querySelector('[data-drop-zone-error]');
    if(error&&!error.id)error.id=`jds-drop-zone-error-${++serial}`;
    state.areas.forEach(area=>{
      const label=area.querySelector('[data-slot="drop-zone-label"]'),description=area.querySelector('[data-slot="drop-zone-description"]'),focus=area.querySelector('[data-drop-zone-focus]');
      if(label&&!label.id)label.id=`jds-drop-zone-label-${++serial}`;
      if(description&&!description.id)description.id=`jds-drop-zone-description-${++serial}`;
      if(focus){if(label)focus.setAttribute('aria-labelledby',label.id);focus.setAttribute('aria-describedby',[description?.id,error?.id].filter(Boolean).join(' '));if(area.hasAttribute('aria-label')){focus.setAttribute('aria-label',area.getAttribute('aria-label'));focus.removeAttribute('aria-labelledby');}}
      if(!input.hasAttribute('aria-label')&&!input.hasAttribute('aria-labelledby')&&label)input.setAttribute('aria-labelledby',label.id);
    });
    if(error)input.setAttribute('aria-describedby',[input.getAttribute('aria-describedby'),error.id].filter(Boolean).join(' '));
    own(root,'[data-slot="drop-zone-file-item"]').forEach(row=>bindRow(state,row));
    syncDisabled(state);
    root.addEventListener('change',event=>{
      if(event.target!==input || state.notifying) return;
      choose(state,[...input.files],{notify:false});
    },true);
    // Property handlers are convenient for custom rejection/retry events as well.
    for(const type of ['retry','reject','remove']){
      const previous=root[`on${type}`];
      let handler=null;
      Object.defineProperty(root,`on${type}`,{get:()=>handler,set:value=>{if(handler)root.removeEventListener(type,handler);handler=typeof value==='function'?value:null;if(handler)root.addEventListener(type,handler);}});
      root[`on${type}`]=previous;
    }
    return state;
  }
  function stateFor(target){const root=target instanceof Element?target.closest(selector):null;return root?init(root):null;}
  function clearDropTargets() {
    document.querySelectorAll(`${selector} [data-drop-target]`).forEach(area=>{
      delete area.dataset.dropTarget;
      stateFor(area)?.depth.set(area,0);
    });
  }
  document.addEventListener('keydown',event=>{if(!event.metaKey&&!event.ctrlKey&&!event.altKey)keyboard=true;if(event.key==='Escape')clearDropTargets();},true);
  document.addEventListener('pointerdown',()=>{keyboard=false;},true);
  document.addEventListener('focusin',event=>{
    const area=event.target.closest?.('[data-slot="drop-zone-area"]');
    if(area&&event.target.matches('[data-drop-zone-focus]')&&keyboard)area.dataset.focusVisible='true';
  });
  document.addEventListener('focusout',event=>{
    const area=event.target.closest?.('[data-slot="drop-zone-area"]');if(area)delete area.dataset.focusVisible;
  });
  document.addEventListener('click',event=>{
    const state=stateFor(event.target);if(!state)return;
    const browse=event.target.closest('[data-slot="drop-zone-trigger"],[data-drop-zone-browse],[data-drop-zone-focus]');
    if(browse){if(!browse.closest('[data-disabled="true"]')&&!browse.disabled)state.root.showPicker();return;}
    const remove=event.target.closest('[data-slot="drop-zone-file-remove-trigger"]');
    const retry=event.target.closest('[data-slot="drop-zone-file-retry-trigger"],[data-drop-zone-retry]');
    if(!remove&&!retry){
      const area=event.target.closest('[data-slot="drop-zone-area"]');
      if(area && !state.input.disabled && area.dataset.disabled!=='true' && !event.target.closest('button,a[href],input,textarea,select,[contenteditable]:not([contenteditable="false"]),[role="button"],[role="textbox"]')){
        area.querySelector('[data-drop-zone-focus]')?.focus({preventScroll:true});
      }
      return;
    }
    event.preventDefault();
    if(state.input.disabled||(remove||retry).matches(':disabled,[aria-disabled="true"]'))return;
    const row=(remove||retry).closest('[data-slot="drop-zone-file-item"]');
    if(!row||row.hasAttribute('data-exiting'))return;
    bindRow(state,row);
    if(retry){
      const event=emit(state.root,'retry',{file:row.file,item:row});
      const request=state.requests.get(row.file);
      if(!event.defaultPrevented && request?.result?.status==='failed')uploadFile(state,row.file,request.url,request.options,true);
      return;
    }
    const focused=row.contains(document.activeElement);
    const siblings=own(state.root,'[data-slot="drop-zone-file-item"]:not([data-exiting])');
    const next=siblings[siblings.indexOf(row)+1]||siblings[siblings.indexOf(row)-1];
    const file=row.file;
    if(file)syncFiles(state,state.files.filter(f=>f!==file));else removeRow(state,row);
    errors(state,[]);
    if(focused)(next?.querySelector('[data-slot="drop-zone-file-remove-trigger"]')||state.areas[0]?.querySelector('[data-slot="drop-zone-trigger"],[data-drop-zone-focus]'))?.focus({preventScroll:true});
    state.notifying=true;
    state.input.dispatchEvent(new Event('input',{bubbles:true}));state.input.dispatchEvent(new Event('change',{bubbles:true}));
    state.notifying=false;
    emit(state.root,'remove',{file,item:row});
  });
  const filesDrag=event=>[...(event.dataTransfer?.types||[])].includes('Files')||[...(event.dataTransfer?.items||[])].some(item=>item.kind==='file');
  for(const type of ['dragenter','dragover','dragleave','drop'])document.addEventListener(type,event=>{
    const area=event.target instanceof Element?event.target.closest('[data-slot="drop-zone-area"]'):null;
    if(!filesDrag(event))return;
    if(!area){
      const state=stateFor(event.target);
      if(state?.input.disabled){event.preventDefault();if(event.dataTransfer)event.dataTransfer.dropEffect='none';}
      return;
    }
    event.preventDefault();
    const state=stateFor(area);if(!state)return;
    if(state.input.disabled||area.dataset.disabled==='true'){if(event.dataTransfer)event.dataTransfer.dropEffect='none';return;}
    if(type==='dragenter'){state.depth.set(area,(state.depth.get(area)||0)+1);area.dataset.dropTarget='true';}
    if(type==='dragover'){if(event.dataTransfer)event.dataTransfer.dropEffect='copy';area.dataset.dropTarget='true';}
    if(type==='dragleave'){const depth=Math.max(0,(state.depth.get(area)||0)-1);state.depth.set(area,depth);if(!depth)delete area.dataset.dropTarget;}
    if(type==='drop'){
      state.depth.set(area,0);delete area.dataset.dropTarget;
      const directories=[...event.dataTransfer.items].map(item=>item.webkitGetAsEntry?.()).filter(entry=>entry?.isDirectory);
      const names=new Set(directories.map(entry=>entry.name));
      const files=[...event.dataTransfer.files].filter(file=>!names.has(file.name));
      const rejections=directories.map(entry=>({file:null,code:'file-directory',message:`${entry.name}: 폴더 대신 파일을 선택하세요.`}));
      state.notifying=true;
      try{choose(state,files,{rejections});}finally{state.notifying=false;}
    }
  });
  document.addEventListener('paste',event=>{
    if(event.defaultPrevented || !(event.target instanceof Element) || !event.clipboardData)return;
    const state=stateFor(event.target);
    if(!state || state.input.disabled || event.target.closest('[data-slot="drop-zone-area"][data-disabled="true"]'))return;
    if(event.target.isContentEditable || event.target.closest('input:not([type="file"]),textarea,[role="textbox"]'))return;
    const files=[...event.clipboardData.files];
    if(!files.length)for(const item of event.clipboardData.items || []){if(item.kind==='file'){const file=item.getAsFile();if(file)files.push(file);}}
    if(!files.length)return;
    event.preventDefault();state.notifying=true;
    try{choose(state,files);}finally{state.notifying=false;}
  });
  for(const type of ['dragend','blur'])window.addEventListener(type,clearDropTargets);
  document.addEventListener('invalid',event=>{
    const state=stateFor(event.target);if(state?.input===event.target){
      event.preventDefault();
      const target=state.root.querySelector('[data-drop-zone-error]');
      if(target){target.textContent=event.target.validationMessage;target.hidden=false;}
      state.areas.forEach(area=>area.setAttribute('aria-invalid','true'));
      if(!state.checking)state.areas[0]?.querySelector('[data-drop-zone-focus]')?.focus();
    }
  },true);
  document.addEventListener('reset',event=>queueMicrotask(()=>{
    if(event.defaultPrevented)return;
    document.querySelectorAll(selector).forEach(root=>{const state=init(root);if(state?.input.form===event.target){syncFiles(state,[],false);errors(state,[]);}});
  }));
  function visit(node){if(!(node instanceof Element))return;if(node.matches(selector))init(node);node.querySelectorAll(selector).forEach(init);}
  visit(document.documentElement);
  new MutationObserver(records=>{
    for(const record of records){if(record.type==='childList')record.addedNodes.forEach(visit);else {const state=stateFor(record.target);if(state)syncDisabled(state);}}
  }).observe(document.documentElement,{subtree:true,childList:true,attributes:true,attributeFilter:['disabled']});
})();
