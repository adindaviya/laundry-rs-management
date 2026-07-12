import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import MesinForm from './Form';

export default function Create() {
    return (
        <AppLayout
            title="Tambah Mesin Laundry"
            subtitle="Tambahkan mesin laundry baru"
        >
            <Head title="Tambah Mesin" />
            <MesinForm isEdit={false} />
        </AppLayout>
    );
}
