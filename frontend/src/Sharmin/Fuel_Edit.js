import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Fuel_Edit() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const vehicles = useOptions('/vehicles', setmsg);
    const drivers = useOptions('/drivers', setmsg);
    const form = useForm('/fuels',
        { vehicle_id: '', driver_id: '', fill_date: '', qty: '', odometer: '', amount: '', remarks: '' },
        { id, notify: setmsg, onSaved: () => redirect('/fuel_list') },
    );

    return (
    <div className="hold-transition sidebar-mini">
      <div className="wrapper">
        <Menu />
        <div className="content-wrapper pb-2 mb-0">
          <div className="content-header">
            <div className="container-fluid">
              <div className="row mb-2">
                <div className="col-sm-6">
                  <h1 className="m-0 text-dark">Update_Fuel</h1>
                </div>
                <div className="col-sm-6">
                  <ol className="breadcrumb float-sm-right">
                    <li className="breadcrumb-item">
                      <a href="#">Fuel</a>
                    </li>
                    <li className="breadcrumb-item active">Update_Fuel</li>
                  </ol>
                </div>
                <h4 style={{color:'blue'}}>{msg}</h4>
              </div>
            </div>
          </div>

          <section className="content">
            <div className="container-fluid">
              <div className="card" >
                <div className="card-body">
                
                  <div className="row">
                    <div className="col-sm-6 col-md-3">
                      <label className="form-label">
                        Vechicle<span className="form-required">*</span>
                      </label>
                      <div className="form-group">
                        <select {...form.field('vehicle_id')} className="form-control selectized form-required">
                          <option value="">Select Vehicle</option>

                          {vehicles.map((d, i) => {
                            return (
                              <option value={d.id} key={i}>
                                {d.name}
                              </option>
                            );
                          })}
                        </select>
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-3">
                      <div className="form-group">
                        <label className="form-label">
                          Added Driver
                          <span className="form-required">*</span>
                        </label>
                        <select {...form.field('driver_id')} className="form-control selectized">
                          <option value="">Select Driver</option>
                          {drivers.map((di, i) => (
                            <option value={di.id} key={i}>
                              {di.name}
                            </option>
                          ))}
                        </select>
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-3">
                      <div className="form-group">
                        <label className="form-label">
                          Fill Date
                          <span className="form-required">*</span>
                        </label>
                        <input {...form.field('fill_date')} type="date" className="form-control datepicker" placeholder="Fuel Fill Date" />
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-3">
                      <div className="form-group">
                        <label className="form-label">
                          Quantity
                          <span className="form-required">*</span>
                        </label>
                        <input {...form.field('qty')} type="text" className="form-control" placeholder="Quantity" />
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-3">
                      <div className="form-group">
                        <label className="form-label">
                          Odometer Reading
                          <span className="form-required">*</span>
                        </label>
                        <input {...form.field('odometer')} type="text" className="form-control" placeholder="Odometer Reading" />
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-3">
                      <div className="form-group">
                        <label className="form-label">
                          Amount<span className="form-required">*</span>
                        </label>
                        <input {...form.field('amount')} type="text" className="form-control" placeholder="Amount" />
                      </div>
                    </div>
                    <div className="col-sm-6 col-md-6">
                      <div className="form-group">
                        <label className="form-label">Comment</label>
                        <input {...form.field('remarks')} type="text" className="form-control" placeholder="Fuel Comments" />
                      </div>
                    </div>
                    <br />
                  </div>
                </div>
                <div className="modal-footer">
                  <button
                    type="submit"
                   
                    onClick={form.save}
                    className="btn btn-primary"
                  >
                   Update Fuel
                  </button>
                </div>
              </div>
            </div>
          </section>
          <br/><br/><br/><br/><br/><br/><br/><br/><br/>
        
         
          
        </div>
        <Footer />
      </div>
    </div>
  );
}
