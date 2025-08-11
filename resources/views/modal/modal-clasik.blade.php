 {{-- Modal --}}
 <div class="modal fade text-left" id="basic-modal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
     role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="myModalLabel1">Basic Modal</h5>
                 <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                     <i data-feather="x">X</i>
                 </button>
             </div>
             <div class="modal-body">
                 <form id="form-input">
                     <div class="is-form-input"></div>
                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn" data-bs-dismiss="modal" id="btn-batal-modal">
                     <i class="bx bx-x d-block d-sm-none"></i>
                     <span class="d-block">Batal</span>
                 </button>
                 <button type="submit" class="btn btn-primary ml-1 btn-simpan-modal" id="btn-simpan-modal" onclick="return false">
                     <i class="bx bx-check d-block d-sm-none"></i>
                     <span class="d-block">Simpan</span>
                 </button>
             </div>
         </div>
     </div>
 </div>
 {{-- End Modal --}}
