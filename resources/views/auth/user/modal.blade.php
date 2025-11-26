<div class="modal fade" id="modalRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                {{-- ID JUDUL (Penting) --}}
                <h5 class="modal-title" id="modalTitle">Add New Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- ID FORM (Penting) --}}
            <form id="formRole" method="POST" action="">
                @csrf
                {{-- ID METHOD FIELD (Penting untuk ubah POST jadi PUT) --}}
                <input type="hidden" name="_method" id="methodField" value="POST">
                
                {{-- ID HIDDEN ID (Opsional tapi berguna) --}}
                <input type="hidden" id="inputId">

                <div class="modal-body">
                    <div class="row mb-3">
                        <label for="inputName" class="col-sm-3 col-form-label">Name</label>
                        <div class="col-sm-9">
                            {{-- ID INPUT NAME --}}
                            <input type="text" id="inputName" name="name" class="form-control" placeholder="Enter Role Name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="inputCode" class="col-sm-3 col-form-label">Code</label>
                        <div class="col-sm-9">
                            {{-- ID INPUT CODE --}}
                            <input type="text" id="inputCode" name="code" class="form-control" placeholder="Role Code" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="inputDescription" class="col-sm-3 col-form-label">Desc</label>
                        <div class="col-sm-9">
                            {{-- ID INPUT DESCRIPTION --}}
                            <textarea id="inputDescription" name="description" class="form-control" placeholder="Description"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>