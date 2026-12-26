import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import FilePreview from '../FilePreview';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Vehicleedit() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const types = useOptions('/vehicle-types', setmsg);
    const form = useForm('/vehicles',
        { vehicle_type_id: '', registration_no: '', name: '', model: '', chassis_no: '', manufacturer: '', color: '', expire_date: '', photo: '', documents: '' },
        { id, files: ['photo', 'documents'], notify: setmsg, onSaved: () => redirect('/vehicle') },
    );

    return (
    <>
      <div className="hold-transition sidebar-mini">
        <div className="wrapper">
          <Menu />
          <div className="content-wrapper">
            <div className="content-header">
              <div className="container-fluid">
                <div className="row mb-2">
                  <div className="col-sm-6">
                    <h1 className="m-0">Edit vehicle </h1>
                  </div>
                  <div className="col-sm-6">
                    <ol className="breadcrumb float-sm-right">
                      <li className="breadcrumb-item"></li>
                      <li className="breadcrumb-item active">Vehicles Add</li>
                    </ol>
                  </div>
                  <h3>{msg}</h3>
                </div>
              </div>
            </div>

            <div className="content">
              <div className="container-fluid">
                <div className="row">
                  <div className="col-lg-12">
                    <div className="card card-primary card-outline">
                      <div className="card-header">
                        <h5 className="m-0">Edit Vehicles</h5>
                      </div>
                      <div className="card-body">
                        <table className="table table-bordered">
                          <tbody>
                            <tr>

                              <th>Vehicle_type</th>
                              <td>
                                <select {...form.field('vehicle_type_id')} className="form-control f">
                                  <option value="">Select type</option>
                                  {types.map((d, i) => {
                                    return (
                                      <option key={i} value={d.id}>{d.title}
                                      </option>
                                    );
                                  })}
                                </select>
                              </td>
                            </tr>
                            <tr>
                              <th>Registration No</th>
                              <td>
                                <input {...form.field('registration_no')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Vehicles Name</th>
                              <td>
                                <input {...form.field('name')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Model</th>
                              <td>
                                <input {...form.field('model')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Chesis No</th>
                              <td>
                                <input {...form.field('chassis_no')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Manufacture</th>
                              <td>
                                <input {...form.field('manufacturer')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Color</th>
                              <td>
                                <input {...form.field('color')} type="text" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Expire_date</th>
                              <td>
                                <input {...form.field('expire_date')} type="date" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <th>Photo</th>
                              <td>
                                <input {...form.file('photo')} type="file" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <FilePreview url={form.record?.photo_url} style={{ width: "250px", height: "200px" }} />
                              </td>
                            </tr>
                            <tr>
                              <th>Documents</th>
                              <td>
                                <input {...form.file('documents')} type="file" className="form-control" />
                              </td>
                            </tr>
                            <tr>
                              <td>
                                <FilePreview url={form.record?.documents_url} style={{ width: "250px", height: "200px" }} />
                              </td>
                            </tr>
                            <tr>
                              <td colSpan={2}>
                                <input
                                  type="submit"
                                  className="btn btn-block btn-primary"
                                  value="Update"
                                  onClick={form.save}
                                />
                              </td>
                            </tr>
                          </tbody>
                        </table>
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
    </>
  );
}
