import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import UserForm from './Form';

export default function Edit({ user }) {
    return (
        <AppLayout
            title="Edit User"
            subtitle="Perbarui data user"
        >
            <Head title="Edit User" />
            <UserForm user={user} isEdit={true} />
        </AppLayout>
    );
}
