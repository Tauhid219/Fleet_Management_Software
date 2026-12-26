import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import PartLines, { withoutEmptyLines } from './PartLines';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Editmaintenance() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const vehicles = useOptions('/vehicles', setmsg);
    const vendors = useOptions('/vendors', setmsg);
    const parts = useOptions('/parts', setmsg);
    const form = useForm('/maintenances',
        { vehicle_id: '', vendor_id: '', start_date: '', end_date: '', details: '', cost: '', status: '', parts: [] },
        { id, notify: setmsg, prepare: withoutEmptyLines, onSaved: () => redirect('/list') },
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
                                    <h1 className="m-0">Edit Maintenance</h1>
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
                                <div className="col-lg-12">
                                    <div className="card card-primary">
                                        <div className="card-header">
                                            <h4>{msg}</h4>
                                            <h3 className="card-title">Maintenance Form</h3>
                                        </div>
                                        {/* <!-- /.card-header --> */}
                                        <div className="card-body">
                                            <div className="form-group">
                                                <label>Vehicle</label>
                                                <select {...form.field('vehicle_id')} className='form-control'>

                                                    {vehicles.map((d, i) => {
                                                        return (
                                                            <option value={d.id} key={i}>{d.name}</option>
                                                        )
                                                    })}
                                                </select>
                                            </div>
                                            <div className="form-group">
                                                <label>Vendor</label>
                                                <select {...form.field('vendor_id')} className='form-control'>

                                                    {vendors.map((d, i) => {
                                                        return (
                                                            <option value={d.id} key={i} >{d.name}</option>
                                                        )
                                                    })}
                                                </select>
                                            </div>

                                            <div className="form-group">
                                                <label>Start Date</label>
                                                <input {...form.field('start_date')} type="date" className="form-control" />
                                            </div>
                                            <div className="form-group">
                                                <label>End Date</label>
                                                <input {...form.field('end_date')} type="date" className="form-control" />
                                            </div>
                                            <div className="form-group">
                                                <label>Details</label>
                                                <input {...form.field('details')} type="text" className="form-control" />
                                            </div>
                                            <PartLines lines={form.values.parts} onChange={(lines) => form.set('parts', lines)} parts={parts} />
<div className="form-group">
                                                <label>Cost</label>
                                                <input {...form.field('cost')} type="text" className="form-control" />
                                            </div>
                                            <div className="form-group">
                                                <label>Status</label>
                                                <div>
                                                    <input {...form.radio('status', 'planned')} /> Planned
                                                    <input {...form.radio('status', 'ongoing')} /> On Going

                                                    <input {...form.radio('status', 'completed')} /> Completed
                                                </div>
                                            </div>
                                        </div>
                                        <div className="card-footer">
                                            <button type="submit" className="btn btn-primary" onClick={form.save}>Update</button>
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
