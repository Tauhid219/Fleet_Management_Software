import React, { useState } from 'react';
import Menu from '../Menu';
import Footer from '../Footer';
import PartLines, { withoutEmptyLines } from './PartLines';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Maintenance() {
    const [msg, setmsg] = useState('');
    const redirect = useRedirect();
    const vehicles = useOptions('/vehicles', setmsg);
    const vendors = useOptions('/vendors', setmsg);
    const parts = useOptions('/parts', setmsg);
    const form = useForm('/maintenances',
        { vehicle_id: '', vendor_id: '', start_date: '', end_date: '', details: '', cost: '', status: '', parts: [] },
        { notify: setmsg, prepare: withoutEmptyLines, onSaved: () => redirect('/list') },
    );

    return (
        <div>
            <div className="hold-transition sidebar-mini">
                <div className="wrapper">
                    <Menu />
                    <div className="content-wrapper">
                        <div className="content-header">
                            <div className="container-fluid">
                                <div className="row mb-2 align-items-center">
                                    <div className="col-sm-6 ">
                                        <h1 className="m-0 ">Add Maintenance</h1>
                                    </div>
                                    <div className="col-sm-6">
                                        <ol className="breadcrumb float-sm-right">
                                            <li className="breadcrumb-item"><a href="#">Home</a></li>
                                            <li className="breadcrumb-item active">Starter Page</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="content">
                            <div className="container-fluid">
                                <div className="row">
                                    <div className="col-md-6 offset-md-3">
                                        <div className="card card-primary">
                                            <div className="card-header">
                                                <h3 className="card-title">Maintenance Form</h3>
                                            </div>

                                            {/* <!-- /.card-header --> */}
                                            <div className="card-body">
                                                <div className="form-group">
                                                    <label>Choose Your Vehicle</label>
                                                    <select {...form.field('vehicle_id')} className='form-control'>
                                                        <option value=''>Select Vehicle</option>

                                                        {vehicles.map((d, i) => {
                                                            return (
                                                                <option value={d.id} key={i}>{d.name}</option>
                                                            )
                                                        })}
                                                    </select>
                                                </div>
                                                <div className="form-group">
                                                    <label>Vendor Name</label>
                                                    <select {...form.field('vendor_id')} className='form-control'>
                                                        <option value=''>Select Vendor</option>
                                                        {vendors.map((d, i) => {
                                                            return (
                                                                <option value={d.id} key={i}>{d.name}</option>
                                                            )
                                                        })}
                                                    </select>
                                                </div>

                                                <div className='row'>
                                                    <div className="col-md-6 form-group">
                                                        <label>Maintenance Start Date</label>
                                                        <input {...form.field('start_date')} type="date" className="form-control" />
                                                    </div>
                                                    <div className="col-md-6 form-group">
                                                        <label>Maintenance End Date</label>
                                                        <input {...form.field('end_date')} type="date" className="form-control" />
                                                    </div>
                                                </div>
                                                <div className="form-group">
                                                    <label>Service Details</label>
                                                    <input {...form.field('details')} type="text" className="form-control" />
                                                </div>

                                                <div className='row'>
                                                    <div className="form-group">

                                                        <div>
                                                            <div className='row'>
                                                                <div className='col-md-12'>
                                                                    <PartLines lines={form.values.parts} onChange={(lines) => form.set('parts', lines)} parts={parts} />
                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>

                                                <div className='row'>
                                                    <div className=" col-md-4 form-group">
                                                        <label>Total Cost</label>
                                                        <input {...form.field('cost')} type="text" className="form-control" />
                                                    </div>
                                                    <div className="col-md-6 offset-md-1 form-group">
                                                        <label>Maintenance Status</label><br />
                                                        <input {...form.radio('status', 'planned')} /> Planned
                                                        <input {...form.radio('status', 'ongoing')} /> On Going
                                                        <input {...form.radio('status', 'completed')} /> Completed
                                                    </div>
                                                </div>
                                            </div>
                                            {/* <!-- /.card-body --> */}

                                            <div className="card-footer">
                                                <button type="submit" className="btn btn-block btn-primary" onClick={form.save}>Submit</button>
                                            </div>
                                            <h4>{msg}</h4>
                                        </div>
                                    </div>
                               
                                </div>

                            </div>
                        </div>

                    </div>

                    <Footer />
                </div>
            </div>
        </div>
    )
}
