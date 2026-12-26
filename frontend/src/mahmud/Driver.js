import React, { useState } from 'react';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm } from '../hooks';

export default function Driver() {
    const [msg, setmsg] = useState('');
    const form = useForm('/drivers',
        { name: '', email: '', phone: '', age: '', license_no: '', license_expire_date: '', experience: '', joining_date: '', reference: '', address: '', status: '', photo: '', documents: '' },
        { files: ['photo', 'documents'], notify: setmsg },
    );

    return (
    <div className="hold-transition sidebar-mini">
      <div className="wrapper">
        <Menu />
        <div className="content-wrapper">
          <div className="content-header">
            <div className="container-fluid">
              <div className="row mb-2">
                <div className="col-sm-6">
                  <h1 className="m-0">Deriver</h1>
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

                <div className="col-lg-12">


                  <div className="card card-primary card-outline">
                    <div className="card-header">
                      <h5 className="m-0">Add New Driver</h5>
                    </div>
                    <div className="card-body">
                      <h4>{msg}</h4>
                      <div className="card-body">
                        <div className="row">
                          <div className="col-6">
                            <div className="form-group">
                              <label class="form-label">Driver Name<span class="form-required"></span></label>
                              <input {...form.field('name')} type="text" className="form-control" id="exampleInputEmail1" required placeholder="Enter Name" />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Phone</label>
                              <input {...form.field('phone')} type="text" className="form-control" id="exampleInputEmail1" required placeholder="Enter Phone Number" />
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label class="form-label">Email<span class="form-required"></span></label>
                              <input {...form.field('email')} type="text" className="form-control" id="exampleInputEmail1" required placeholder="Enter Email" />
                            </div>

                            <div className="form-group">
                              <label for="exampleInputEmail1">Age</label>
                              <input {...form.field('age')} type="text" className="form-control" id="exampleInputEmail1" placeholder="Enter Age" required />
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputEmail1">License Number</label>
                              <input {...form.field('license_no')} type="text" className="form-control" id="exampleInputEmail1" placeholder="Enter License Number" required />
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputEmail1">Exprience</label>
                              <input {...form.field('experience')} type="text" className="form-control" id="exampleInputEmail1" placeholder="Enter Exprience" required />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">License Expire Date</label>
                              <input {...form.field('license_expire_date')} type="date" className="form-control" id="exampleInputEmail1" placeholder="Enter License Expire Date" required />
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputEmail1">Reference</label>
                              <input {...form.field('reference')} type="text" className="form-control" id="exampleInputEmail1" placeholder="Enter Reference" required />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Joining Date</label>
                              <input {...form.field('joining_date')} type="date" className="form-control" required id="exampleInputEmail1" placeholder="Enter Joining Date" />
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputEmail1">Address</label>
                              <input {...form.field('address')} type="text" className="form-control" id="exampleInputEmail1" placeholder="Enter Address" required />
                            </div>
                            <div className="form-group">
                              <label for="exampleInputFile">Photo</label>
                              <div className="input-group">
                                <div className="custom-file">
                                  <input {...form.file('photo')} type="file" className="custom-file-input" id="exampleInputFile" />
                                  <label className="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div className="col-6">
                            <div className="form-group">
                              <label for="exampleInputFile">Document</label>
                              <div className="input-group">
                                <div className="custom-file">
                                  <input {...form.file('documents')} type="file" className="custom-file-input" id="exampleInputFile" />
                                  <label className="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                              </div>
                            </div>
                            <div className="form-group">
                              <label for="exampleInputEmail1">Status</label>
                              <input {...form.radio('status', 'active')} id="exampleInputEmail1" />Active
                              <input {...form.radio('status', 'inactive')} id="exampleInputEmail1" />Inactive

                            </div>
                          </div>
                          <div className="col-6">

                            <div className="form-group">
                              <label for="exampleInputEmail1"></label>
                              <input type="submit" className="btn btn-primary btn-block" value="Save" onClick={form.save} />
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

        <Footer />
      </div>
    </div>
  )
}
