<div>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <!-- Profile Image -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="profile-user-img img-circle" width="100" height="100"
                                        src="{{ $photo ? $photo->temporaryUrl() : ($data->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . $data->photo_url)) }}"
                                        alt="{{ $data->name }}">
                                </div>

                                <h3 class="profile-username text-center">{{ $data->name }}</h3>
                                <p class="text-muted text-center">{{ ucfirst($data->getRoleNames()) }}</p>

                                <form wire:submit.prevent="save" enctype="multipart/form-data">
                                    <div class="row text-center">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-xs bg-{{ ApplicationHelper::color() }}">
                                                <i class="fas fa-camera"></i> Upload
                                            </button>
                                            <input type="file" wire:model="photo"
                                                accept="image/png, image/gif, image/jpeg">
                                        </div>
                                        @error('photo') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- /.Profile Image -->

                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-tabs">
                            <div class="card-header p-0 pt-1">
                                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-personal-tab" data-toggle="pill"
                                            href="#custom-tabs-one-personal" role="tab" aria-controls="custom-tabs-one-personal"
                                            aria-selected="true">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-security-tab" data-toggle="pill"
                                            href="#custom-tabs-one-security" role="tab" aria-controls="custom-tabs-one-security"
                                            aria-selected="true">Security</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-one-tabContent">
                                    <div class="tab-pane fade active show" id="custom-tabs-one-personal" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-personal-tab">
                                        <livewire:content.admin.account.profile.profile-personal />
                                    </div>
                                    <div class="tab-pane fade active" id="custom-tabs-one-security" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-security-tab">
                                        <livewire:content.admin.account.profile.profile-security />
                                    </div>
                                </div>
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
</div>
{!! ApplicationHelper::title('Profile') !!}