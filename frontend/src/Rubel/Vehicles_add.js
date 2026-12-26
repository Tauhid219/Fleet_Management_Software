import React, { useState } from 'react';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Vehicles_add() {
    const [msg, setmsg] = useState('');
    const redirect = useRedirect();
    const types = useOptions('/vehicle-types', setmsg);
    const form = useForm('/vehicles',
        { vehicle_type_id: '', registration_no: '', name: '', model: '', chassis_no: '', manufacturer: '', color: '', expire_date: '', photo: '', documents: '' },
        { files: ['photo', 'documents'], notify: setmsg, onSaved: () => redirect('/vehicle') },
    );

    return (
    <>
      <div className="hold-transition sidebar-mini">
            <div className="wrapper">
            <Menu/>
            <div className="content-wrapper">
            <div className="content-header">
                <div className="container-fluid">
                <div className="row mb-2">
                    <div className="col-sm-6">
                    <h1 className="m-0">Vehicle Add</h1>
                    </div>
                    <div className="col-sm-6">
                    <ol className="breadcrumb float-sm-right">
                        <li className="breadcrumb-item"> 
                        </li>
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
                        <h5 className="m-0">Add Vehicles</h5>
                        </div>
                        <div className="card-body">
                       <table className='table table-bordered'>
                            <tbody>
                            <tr>
                                <th>Vehicle Type</th>
                                <td>
                                    <select {...form.field('vehicle_type_id')} className='form-control'>
                                        <option value="">Select Vehicle Type</option>
                                        {types.map((d,i)=>{
                                            return(
                                                <option value={d.id} key={i}>{d.title}</option>
                                            )
                                        })}
                                        
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>Registration No *</th>
                                <td><input {...form.field('registration_no')} type='text' className='form-control' placeholder="Registration no" /></td>
                            </tr>
                            <tr>
                                <th>Vehicles Name</th>
                                <td><input {...form.field('name')} type='text' className='form-control' placeholder="vehicles Name" /></td>
                            </tr>
                            <tr>
                                <th>Model</th>
                                <td><input {...form.field('model')} type='text' className='form-control' placeholder="input Model" /></td>
                            </tr>
                            <tr>
                                <th>Chesis No</th>
                                <td><input {...form.field('chassis_no')} type='text' className='form-control' placeholder="Chesis No" /></td>
                            </tr>
                            <tr>
                                <th>Manufacture</th>
                                <td><input {...form.field('manufacturer')} type='text' className='form-control' placeholder="Manufacture" /></td>
                            </tr>
                            <tr>
                                <th>Color</th>
                                <td><input {...form.field('color')} type='text' className='form-control' placeholder="Color Name" /></td>
                            </tr>
                            <tr>
                                <th>Expire_date</th>
                                <td><input {...form.field('expire_date')} type="date" className='form-control' placeholder="Expire date" /></td>
                            </tr> 
                            <tr>
                                <th>Photo</th>
                                <td><input {...form.file('photo')} type='file' className='form-control' /></td>
                            </tr>
                            <tr>
                                <th>Documents</th>
                                <td><input {...form.file('documents')} type='file' className='form-control' /></td>
                            </tr>
                            <tr>
                                <td colSpan={2}><input type='submit' className='btn btn-block btn-primary' value="Save" onClick={form.save}/></td>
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
          <Footer/>
            </div>
        </div>
    
    </>
    
  );
}
