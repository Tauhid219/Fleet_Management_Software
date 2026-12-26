import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useList } from '../hooks';

export default function Type_list() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/vehicle-types', setmsg);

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
                    <h1 className="m-0 ">Vehicles Type List</h1>
                    </div>
                    <div className="col-sm-12 bg-primary">
                    <ol className="breadcrumb float-sm-right">
                        <li className="breadcrumb-item"></li>
                        <li className="breadcrumb-item active">Admin List</li>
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
                        <h5 className="m-0 ">Vehicles Type List</h5>      
                        </div>
                        <h4>{msg}</h4>
                        <div className="card-body">
                        <table className='table table-bordered'>
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            {list.rows.map((d,i)=>
                                    <tr key={i}>
                                        <td>{list.first + i}</td>
                                        <td>{d.title}</td>
                                        <td>
                                            <button onClick={()=>list.remove(d.id)} className="btn btn-xs btn-danger">Delete</button>
                                            <button onClick={()=>navigate(`/typeedit/${d.id}`)} className="btn btn-xs btn-primary">Edit</button>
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
  );
}
