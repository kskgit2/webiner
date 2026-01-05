<style>
  .sched-overlay{
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1050;
    padding: 20px;
  }
  .sched-overlay.show{ display: flex; }
  .sched-modal{
    width: 980px;
    max-width: 100%;
    background:#fff;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0,0,0,.35);
    border: 1px solid #e5e7eb;
  }
  .sched-header{
    padding: 14px 16px;
    border-bottom: 1px solid #e5e7eb;
    display:flex;
    align-items:center;
    justify-content: space-between;
    font-weight:700;
  }
  .sched-body{
    padding: 16px;
    max-height: calc(100vh - 160px);
    overflow: scroll;
  }
  .sched-footer{
    padding: 12px 16px;
    border-top: 1px solid #e5e7eb;
    display:flex;
    justify-content: flex-end;
    gap: 10px;
  }
  .sched-row{
    display:grid;
    grid-template-columns: 1.2fr 1.6fr 1.8fr 1.6fr;
    gap: 16px;
    align-items: center;
    padding: 14px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    margin-bottom: 12px;
  }
  .sched-title{
    font-weight:800;
    margin-bottom: 8px;
  }
  .sched-field .label{
    font-size: 12px;
    color:#6b7280;
    margin-bottom: 6px;
  }
  .sched-inline{
    display:flex;
    align-items:center;
    gap: 8px;
  }
  .sched-week{
    display:flex;
    align-items:center;
    gap: 15px;
    margin-left: 5px;
  }
  .sched-chip{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:28px;
    height:28px;
  }
  .sched-add{
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
    padding: 10px 12px;
    text-align: center;
    color:#2563eb;
    cursor: pointer;
  }
  .sched-delete{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:8px;
    padding:6px 10px;
  }
  .sched-note{
    color:#6b7280;
    font-size: 13px;
    padding: 4px 2px 10px;
  }
  .form-check-input{
    min-width: 18px;
    min-height: 18px;
    width: 18px;
    height: 18px;
    margin-right: 3px;
  }
</style>

<div class="sched-overlay">
  <div class="sched-modal">
    <div class="sched-header">
      <div>動画の再生日時と繰り返し設定を定義します。</div>
      <button type="button" class="sched-delete sched-close"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="sched-body">
      <div class="sched-rows">
        <div class="sched-row" data-row>
          <div class="sched-field">
            <div class="sched-title">期間設定</div>
            <div class="label">開始日</div>
            <div class="sched-inline">
              <input type="date" class="form-control" value="2025-09-14" style="height:36px;">
            </div>
          </div>
          <div class="sched-field">
            <div class="sched-title">時間と繰り返し</div>
            <div class="sched-inline" style="gap:12px;">
              <div>
                <div class="label">開始時間</div>
                <div class="sched-inline">
                  <input type="time" class="form-control" value="09:00" style="width:120px;height:36px;">
                </div>
              </div>
              <div>
                <div class="label">終了時間</div>
                <div class="sched-inline">
                  <input type="time" class="form-control" value="17:00" style="width:120px;height:36px;">
                </div>
              </div>
              <div>
                <div class="label">繰り返し</div>
                <div class="sched-inline">
                  <select class="form-select" style="height:36px;width:110px;">
                    <option>毎週</option>
                    <option>毎日</option>
                    <option>隔週</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="sched-field">
            <div class="label">再生曜日</div>
            <label class="form-check-label"><input type="checkbox" class="form-check-input me-1 sched-all">全曜選択</label>
            <div class="sched-week">
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w">日</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w" checked>月</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w" checked>火</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w" checked>水</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w" checked>木</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w">金</label>
              <label class="sched-chip"><input type="checkbox" class="form-check-input sched-w">土</label>
            </div>
          </div>
          <div class="text-end">
            <button type="button" class="sched-delete sched-remove"><span class="material-symbols-outlined">delete</span></button>
          </div>
        </div>
      </div>

      <div class="sched-add sched-row-add"><span class="material-symbols-outlined align-middle me-1">add</span>スケジュールを追加</div>
    </div>
    <div class="sched-footer">
      <button type="button" class="btn btn-light sched-cancel">キャンセル</button>
      <button type="button" class="btn btn-primary">スケジュールを保存</button>
    </div>
  </div>
</div>

<script>
  (function(){
    function syncChipStates(scope){
      (scope || document).querySelectorAll(".sched-chip").forEach(function(chip){
        var input = chip.querySelector("input");
        chip.classList.toggle("active", input.checked);
        chip.addEventListener("click", function(e){
          if(e.target.tagName !== "INPUT"){
            input.checked = !input.checked;
          }
          chip.classList.toggle("active", input.checked);
        });
      });
      (scope || document).querySelectorAll("[data-row] .sched-all").forEach(function(all){
        all.addEventListener("change", function(){
          var row = all.closest("[data-row]");
          row.querySelectorAll(".sched-w").forEach(function(w){
            w.checked = all.checked;
            var chip = w.closest(".sched-chip");
            if(chip){ chip.classList.toggle("active", w.checked); }
          });
        });
      });
    }
    syncChipStates();

    var addBtn = document.querySelector(".sched-row-add");
    var rows = document.querySelector(".sched-rows");
    if(addBtn && rows){
      addBtn.addEventListener("click", function(){
        var first = rows.querySelector("[data-row]");
        var clone = first.cloneNode(true);
        // reset inputs
        clone.querySelectorAll("input").forEach(function(i){
          if(i.type === "time") i.value = i.defaultValue;
          if(i.type === "date") i.value = i.value;
          if(i.type === "checkbox"){
            i.checked = i.classList.contains("sched-w") ? false : false;
          }
        });
        clone.querySelectorAll(".sched-chip").forEach(function(c){ c.classList.remove("active"); });
        rows.appendChild(clone);
        bindRemove(clone);
        syncChipStates(clone);
      });
    }
    function bindRemove(scope){
      (scope || document).querySelectorAll(".sched-remove").forEach(function(btn){
        btn.addEventListener("click", function(){
          var row = btn.closest("[data-row]");
          if(document.querySelectorAll(".sched-rows [data-row]").length > 1){
            row.remove();
          }
        });
      });
    }
    bindRemove();
  })();
</script>

