<div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row p-0 pl-3 pr-3 mt-3">
                                    <div class="col-sm-12 col-lg-8">
                                        Filter Leads :
                                    </div>

                                </div>
                                <div class="row p-0 pl-3 pr-3 mt-3">
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label>Select List</label>
                                            <select class="form-control" name="listId" id="listId">
                                                <option value="all">All</option>
                                                <?php $__currentLoopData = $lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($list->id); ?>" <?php if(isset($selected_list) && $list->id
                                                    ==
                                                    $selected_list): ?> selected <?php endif; ?>>
                                                    <?php echo e($list->list_name); ?>

                                                </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label>Select Lead Stage</label>
                                            <select class="form-control" name="stageId" id="stageId">
                                                <option value="all">All</option>
                                                <?php $__currentLoopData = $leadstages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leadstage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($leadstage->id); ?>" <?php if(isset($selected_stage) &&
                                                    $leadstage->
                                                    id == $selected_stage): ?> selected <?php endif; ?>>
                                                    <?php echo e($leadstage->lead_stage); ?>

                                                </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label for="search_date">From Date</label>
                                            <div class="input-group date" id="search_date" data-target-input="nearest">
                                                <input type="text" name="fromdate" placeholder="dd/mm/yy" id="shdate"
                                                    value="<?php echo e(isset($search_date)?$search_date:''); ?>"
                                                    class="form-control datetimepicker-input" data-target="#shdate"
                                                    autocomplete="off">
                                                <div class="input-group-append" data-target="#search_date"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-2">
                                        <div class="form-group">
                                            <label for="search_date">To Date</label>
                                            <div class="input-group date" id="search_date1" data-target-input="nearest">
                                                <input type="text" name="todate" placeholder="dd/mm/yy" id="shdate"
                                                    value="<?php echo e(isset($search_date)?$search_date:''); ?>"
                                                    class="form-control datetimepicker-input" data-target="#shdate"
                                                    autocomplete="off">
                                                <div class="input-group-append" data-target="#search_date1"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-0 pl-3 pr-3 mt-3">
                                    <div class="col-sm-12 col-lg-8">

                                    </div>

                                    <div class="col-sm-6 col-lg-2 col-md-4">
                                        <button class="form-control btn btn-danger" id="leadSearch">Search</button>
                                    </div>
                                    <div class="col-sm-6 col-lg-2 col-md-4">
                                        <button class="form-control btn btn-dark" id="resetleadSearch">Reset</button>
                                    </div>
                                </div>
                                <hr>
                                <!-- /.card-header -->
                                <div class="card-body p-0 pl-3 pr-3">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped custom-table" id="leadtable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="width: 10px">
                                                    </th>
                                                    <th>Lead Name</th>
                                                    <th>Email</th>
                                                    <th>Phone Number</th>
                                                    <th>Lead Stage</th>
                                                    <th>Activity</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $advanced_leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                    <td data-toggle="collapse" href="#collapseExample<?php echo e($loop->index); ?>"
                                                        role="button" aria-expanded="false"
                                                        aria-controls="collapseExample<?php echo e($loop->index); ?>">
                                                        <div class="d-flex">
                                                        <?php echo e($loop->iteration); ?>&nbsp;<i class="fas fa-chevron-down"></i>&nbsp;

                                                        </div>
                                                    </td>
                                                    <td><?php echo e($lead->lead_name); ?></td>
                                                    <td><?php echo e($lead->email); ?></td>
                                                    <td><?php echo e($lead->phone); ?></td>

                                                    <td>
                                                        <button disabled class="btn btn-dark btn-block changeLead"
                                                            style="min-width:110px" leadId="<?php echo e($lead->id); ?>"
                                                            leadstage_id="<?php echo e($lead->leadstage_id??''); ?>"
                                                            data-toggle="modal" data-target="#modal-changeLead"
                                                            data-placement="top"
                                                            title="Change Lead Stage"><?php echo e($lead->leadstage->lead_stage??'N/A'); ?></button>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-success btn-block addFollowUp"
                                                            style="min-width:110px" leadId="<?php echo e($lead->id); ?>"
                                                            activity_id="<?php echo e($lead->activity_id??''); ?>" data-templates='<?php echo json_encode($templates, 15, 512) ?>' data-toggle="modal"
                                                            data-target="#modal-addFollowUp" data-placement="top"
                                                            title="Add Follow Ups"><?php echo e($lead->activity->activity_name??'N/A'); ?></button>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <a href="/editlead/<?php echo e($lead->id); ?>" class="mr-2"><i
                                                                    class="fas fa-edit"></i></a>
                                                            <a type="button" class="delete-lead mr-2"
                                                                data-url="<?php echo e(route('lead.deletelead', $lead->id)); ?>"><i
                                                                    class="fas fa-trash-alt"></i></a>
                                                            <a type="button" class="tocustomer" title="Add To Customer"
                                                                data-url="<?php echo e(route('lead.changetocustomer', $lead->id)); ?>"><i
                                                                    class="fas fa-user-plus"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="collapse" id="collapseExample<?php echo e($loop->index); ?>">
                                                    <td colspan="11">
                                                    <div class="table-responsive">
                                                        <?php if($lead->followUps->isNotEmpty()): ?>
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Activity</th>
                                                                    <th>Response</th>
                                                                    <th>conducted Date</th>
                                                                    <th>Continue Follow up?</th>
                                                                    <th>Next Followup date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                
                                                                <?php $__currentLoopData = $lead->followUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followUp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td><?php echo e($followUp->activity->activity_name); ?></td>
                                                                    <td><?php echo e($followUp->response->response); ?></td>
                                                                    <td><?php echo e($followUp->conducted_date); ?></td>
                                                                    <td><?php echo e($followUp->followup); ?></td>
                                                                    <td><?php echo e($followUp->nextschedule_date); ?></td>
                                                                </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <?php else: ?>
                                                        <p>No Followup Data</p>
                                                    <?php endif; ?>
                                                    </td>
                                                </tr>
                                                
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="mt-5 ml-auto mr-4">
                                    <div class="">
                                    <?php echo e($advanced_leads->appends(['id' => $id])->links('pagination::bootstrap-4')); ?>

                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div><?php /**PATH /home/edguidei/public_html/crm/resources/views/layouts/user/advancedlead.blade.php ENDPATH**/ ?>