    <!-- Basic modal -->
    <div class="modal" id="modaldemo8">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">إضافة قسم</h6><button aria-label="Close" class="close"
                        data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('dashboard.category.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for=""> Name </label>
                            <input type="text" name="name" class="form-control" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="description"> Description </label>
                            <textarea name="description" rows="5" cols="10" id="description" class="form-control"></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-outline-success" type="submit"> Add </button>
                    <button class="btn-outline-secondary" data-dismiss="modal" type="button">Close</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Basic modal -->
