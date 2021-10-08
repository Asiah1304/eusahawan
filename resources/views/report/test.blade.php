<div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                    <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Marking Details</h6>
                                    </div>
                                    <div class="box-body p-3">
                                        <div id="penaziran_form">
                                        <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold">
                                                        Penaziran List
                                                        <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="row penaziran-controls">
                                                            <div class="input-group col-sm-12">
                                                            @if($attandee->event->audit_item)
                                                                @foreach( $attandee->event->audit_item as $index => $penaziran )
                                                                    <div class="col-sm-6 mt-2">
                                                                        <input type='hidden' value="{{$penaziran->_id}}" name="audit_item_id[]">
                                                                        
                                                                        <input type="text" class="form-control penaziran" value="{{$penaziran->name}}" readonly>                     
                                                                    </div>
                                                                    <div class="col-sm-6 mt-2">
                                                                        @if(!empty($audit->get('mark')))
                                                                            <input type="number" id="mark-{{$index}}" class="form-control penaziran" name="mark[]" value="{{$audit->get('mark')[$index]}}" placeholder="100" required>                     
                                                                        @else
                                                                        <input type="number" id ="mark-{{$index}}" class="form-control penaziran" name="mark[]" value="" placeholder="100" required>                     
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <input type="hidden" name="auditor_id" value="{{Auth::id()}}">
                                    <input type='hidden' id='status' name="status" value='complete'>
                                    <input type='hidden' name="type" value='private'>
                                    <input type='hidden' name="event_id" value='{{$attandee->event_id}}'>
                                     <input type="hidden" name="attendees_id" value="{{$attandee->_id}}">
                                      @if(count($audit)>0 )
                                            <input type="hidden" name="audit_id" value="{{$audit->get('_id')}}">
                                       @endif
                                <div class="border rounded bg-white col-md-auto mb-3 mt-3">
                                    <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Penaziran Attachment</h6>
                                    </div>
                                    <div class="box-body p-3">
                                        <div class="row form-group">
                                            <div class="col-12 col-md-12">
                                                <div class="control-group" id="fields">
                                                    <div class="row">
                                                        <label class="control-label col" for="field1"> File  
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <label class="control-label col mr-5" for="field1"> Description  
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                    </div>
                                                    <div class="controls">
                                                        <div class="entry input-group upload-input-group mt-1">
                                                   
                                                            <input class="form-control"   name="penaziran_doc[]" type="file" accept="application/pdf" required>

                                                            <input class="form-control ml-4 mr-2"   name="penaziran_desc[]" type="text" placeholder="Description" >
                                                       
                                                             <button class="btn btn-upload btn-success btn-add" type="button">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Uploaded Document</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                        <div class="col s12" style="overflow: auto">
                                            <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width:100%;"></table>
                                        </div>
                                        </div>  
                                    </div>
                                </div>
