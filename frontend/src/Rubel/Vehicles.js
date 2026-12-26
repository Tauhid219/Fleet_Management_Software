import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import FilePreview from '../FilePreview';
import { useList } from '../hooks';

export default function Vehicles() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/vehicles', setmsg);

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
                    <h1 className="m-0">Vehicles List</h1>
                    </div>
                    <div className="col-sm-12">
                    <ol className="breadcrumb float-sm-right">
                        <li className="breadcrumb-item"></li>
                        <li className="breadcrumb-item">Vhicle List</li>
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
                        <h5 className="m-0">Vehicles List</h5>      
                        </div>
                        <h4>{msg}</h4>
                        <div className="card-body">
                        <table className='table table-bordered table-responsive'>
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Type</th>
                                    <th>Registration_no</th>
                                    <th>Name</th>
                                    <th>Model</th>
                                    <th>Chesis number</th>
                                    <th>Manufacture</th>
                                    <th>Color</th>
                                    <th>Expire date</th>
                                    <th>Photo</th>
                                    <th>Documents</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                    {list.rows.map((d,i)=>
                                    <tr key={i}>
                                        <td>{list.first + i}</td>
                                        <td>{d.vehicle_type.title}</td>
                                        <td>{d.registration_no}</td>
                                        <td>{d.name}</td>
                                        <td>{d.model}</td>
                                        <td>{d.chassis_no}</td>
                                        <td>{d.manufacturer}</td>
                                        <td>{d.color}</td>
                                        <td>{d.expire_date}</td>
                                        <td><FilePreview url={d.photo_url} width="100" /></td>
                                        <td><FilePreview url={d.documents_url} width="100" /></td>
                                        <td>
                                            <button onClick={()=>list.remove(d.id)} className="btn btn-xs btn-danger">Delete</button>
                                            <button onClick={()=>navigate(`/editvehicle/${d.id}`)} className="btn btn-xs btn-primary">Edit</button>
                                        </td>
                                    </tr>
                                )}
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
  )
}
