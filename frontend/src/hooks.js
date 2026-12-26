import { useCallback, useEffect, useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api, errorText } from './api';

// `notify` shows a message on the page. Pass the setter of a state, which never changes.

/**
 * The records of a resource, one page at a time. Show <Pager {...list.pager} /> below the table.
 * `version` changes whenever a record was saved or deleted.
 */
export function useList(path, notify) {
    const [rows, setRows] = useState([]);
    const [meta, setMeta] = useState(null);
    const [page, setPage] = useState(1);
    const [version, setVersion] = useState(0);

    useEffect(() => {
        let current = true;
        api.get(path, { params: { page } }).then(({ data }) => {
            if (!current) {
                return;
            }
            if (data.data.length === 0 && page > 1) {
                setPage(page - 1); // the last record of this page was deleted
                return;
            }
            setRows(data.data);
            setMeta(data.meta ?? null);
        }).catch((error) => current && notify(errorText(error)));
        return () => { current = false; };
    }, [path, page, version, notify]);

    const reload = () => setVersion((v) => v + 1);
    const remove = async (id) => {
        try {
            await api.delete(`${path}/${id}`);
            notify('Successfully deleted!');
            reload();
        } catch (error) {
            notify(errorText(error));
        }
    };

    return { rows, version, first: meta?.from ?? 1, reload, remove, pager: { meta, setPage } };
}

/** All records of a resource, for a <select>. */
export function useOptions(path, notify) {
    const [options, setOptions] = useState([]);

    useEffect(() => {
        let current = true;
        const load = async () => {
            const all = [];
            for (let page = 1, last = 1; page <= last && current; page++) {
                const { data } = await api.get(path, { params: { page } });
                all.push(...data.data);
                last = data.meta?.last_page ?? 1;
            }
            return all;
        };
        load().then((all) => current && setOptions(all)).catch((error) => current && notify(errorText(error)));
        return () => { current = false; };
    }, [path, notify]);

    return options;
}

/**
 * A form that adds a record, or changes the one with the given id.
 *
 * `empty` holds the fields with their first values, `files` the names of the file fields.
 * `prepare` can change the values before they are sent. `onSaved` runs after a successful save.
 */
export function useForm(path, empty, { id, files = [], notify, prepare, onSaved } = {}) {
    const blank = useRef(empty).current;
    const [values, setValues] = useState(blank);
    const [record, setRecord] = useState(null);
    const saving = useRef(false);
    const fileInputs = useRef({});

    useEffect(() => {
        if (!id) {
            return undefined;
        }
        let current = true;
        api.get(`${path}/${id}`).then(({ data }) => {
            if (current) {
                setRecord(data.data);
                setValues(Object.fromEntries(Object.keys(blank).map((name) => [name, data.data[name] ?? blank[name]])));
            }
        }).catch((error) => current && notify(errorText(error)));
        return () => { current = false; };
    }, [path, id, blank, notify]);

    const set = (name, value) => setValues((old) => ({ ...old, [name]: value }));

    const send = () => {
        const body = prepare ? prepare(values) : values;
        if (files.length === 0) {
            return id ? api.put(`${path}/${id}`, body) : api.post(path, body);
        }
        const form = new FormData();
        Object.entries(body).forEach(([name, value]) => {
            if (!files.includes(name) || value) {
                form.append(name, value);
            }
        });
        if (id) {
            form.append('_method', 'PUT'); // PHP reads files from POST requests only
        }
        return api.post(id ? `${path}/${id}` : path, form);
    };

    const save = async () => {
        // An unloaded record must not be overwritten with empty fields.
        if (saving.current || (id && !record)) {
            return;
        }
        saving.current = true;
        notify('');
        try {
            await send();
            notify(id ? 'Successfully Updated!' : 'Successfully Inserted!');
            if (!id) {
                setValues(blank);
                Object.values(fileInputs.current).forEach((input) => { if (input) input.value = ''; });
            }
            onSaved?.();
        } catch (error) {
            notify(errorText(error));
        } finally {
            saving.current = false;
        }
    };

    return {
        values,
        record,
        set,
        save,
        // Props for the inputs: <input type="text" {...form.field('name')} />
        field: (name) => ({ name, value: values[name], onChange: (e) => set(name, e.target.value) }),
        radio: (name, value) => ({ type: 'radio', name, value, checked: values[name] === value, onChange: () => set(name, value) }),
        file: (name) => ({ name, ref: (input) => { fileInputs.current[name] = input; }, onChange: (e) => set(name, e.target.files[0] ?? '') }),
    };
}

/** Opens another page after the user had time to read the message. */
export function useRedirect() {
    const navigate = useNavigate();
    const timer = useRef();
    useEffect(() => () => clearTimeout(timer.current), []);

    return useCallback((to) => {
        clearTimeout(timer.current);
        timer.current = setTimeout(() => navigate(to), 1500);
    }, [navigate]);
}

/** A report over a period. Without dates the API chooses the current month. */
export function useReport(path, notify) {
    const [period, setPeriod] = useState({ from: '', to: '' });
    const [rows, setRows] = useState([]);

    const load = useCallback((params) => {
        notify('');
        return api.get(path, { params }).then(({ data }) => {
            setRows(data.data);
            setPeriod({ from: data.summary.from, to: data.summary.to });
            if (data.data.length === 0) {
                notify('Nothing found in this period.');
            }
        }).catch((error) => notify(errorText(error)));
    }, [path, notify]);

    useEffect(() => { load(); }, [load]);

    return {
        rows,
        search: () => load(period),
        date: (name) => ({ value: period[name], onChange: (e) => setPeriod((old) => ({ ...old, [name]: e.target.value })) }),
    };
}
