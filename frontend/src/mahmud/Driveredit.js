import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import FilePreview from '../FilePreview';
import { useForm, useRedirect } from '../hooks';

export default function Driveredit() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const form = useForm('/drivers',
        { name: '', email: '', phone: '', age: '', license_no: '', license_expire_date: '', experience: '', joining_date: '', reference: '', address: '', status: '', photo: '', documents: '' },
        { id, files: ['photo', 'documents'], notify: setmsg, onSaved: () => redirect('/driverlist') },
    );

    return (<div className="hold-transition sidebar-mini">
    <div className="wrapper">
      <Menu />
      <div className="content-wrapper">
        <div className="content-header">
          <div className="container-fluid">
            <div className="row mb-2">
              <div className="col-sm-6">
                <h1 className="m-0">Driver</h1>
              </div>
              <div className="col-sm-6">
                <ol className="breadcrumb float-sm-right">
                  <li className="breadcrumb-item"><a href="#">Home</a></li>
                  <li className="breadcrumb-item active">Driver</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <div className="content">
          <div className="container-fluid">
            <div className="row">
              <div className="col-md-12">
                <div className="card card-primary card-outline">
                  <div className="card-header">
                    <h5 className="m-0">Edit driver</h5>
                  </div>
                  <div className="card-body">
                    <h4>{msg}</h4>
                    <div action="" method="post" enctype="multipart/form-data">
                      <div className="card-body">
                        <div className="row">
                          <div className="col-6">
                            <div className="form-group">


                              <label for="exampleInputEmail1">Name</label>
                              <input {...form.field('name')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Email</label>
                              <input {...form.field('email')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">License Number</label>
                              <input {...form.field('license_no')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">License Expire Date</label>
                              <input {...form.field('license_expire_date')} type="date" className="form-control" id="exampleInputEmail1" autocomplete="off" aria-invalid="false" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputFile">Document</label>
                              <div className="input-group">
                                <div className="custom-file">
                                  <input {...form.file('documents')} type="file" className="custom-file-input" id="exampleInputFile" />
                                  <label className="custom-file-label" for="exampleInputFile">Choose file</label>                                
                                </div>                             
                              </div>
                              <label for="exampleInputEmail1"><FilePreview url={form.record?.documents_url} height={50} /> </label>
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Status</label>

                              <input {...form.radio('status', 'active')} className="" id="exampleInputEmail1" />
                                <label> Active </label>

                              <input {...form.radio('status', 'inactive')} className="" id="exampleInputEmail1" />
                                <label> InActive </label>
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputEmail1">Phone</label>
                              <input {...form.field('phone')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Age</label>
                              <input {...form.field('age')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Exprience</label>
                              <input {...form.field('experience')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Joining Date</label>
                              <input {...form.field('joining_date')} type="date" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Reference</label>
                              <input {...form.field('reference')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Address </label>
                              <input {...form.field('address')} type="text" className="form-control" id="exampleInputEmail1" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputFile">Photo</label>
                              <div className="input-group">
                                <div className="custom-file">
                                  <input {...form.file('photo')} type="file" className="custom-file-input" id="exampleInputFile" />
                                  <label className="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                              </div>
                              <label for="exampleInputEmail1"><FilePreview url={form.record?.photo_url} height={50} /> </label>
                            </div>  
                          </div>


                          <div className='col-md-12'>
                            <div className="form-group">
                              <label for="exampleInputEmail1"></label>
                              <input type="submit" className="btn btn-primary btn-block" value="Update" onClick={form.save} />
                            </div>
                          </div>
                        </div>

                      </div>


                      <div className="card-footer">

                      </div>
                    </div>
                  </div>
                </div>
              </div>


            </div>

          </div>
        </div>

      </div>

      <Footer />
    </div>
  </div>
  )
}
