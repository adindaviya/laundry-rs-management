import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import UserForm from './Form';

export default function Create() {
    return (
        <AppLayout
            title="Tambah User"
            subtitle="Tambahkan user baru"
        >
            <Head title="Tambah User" />
            <UserForm isEdit={false} />
        </AppLayout>
    );
}
