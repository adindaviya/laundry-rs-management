import { Head } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import MesinForm from './Form';

export default function Edit({ mesin }) {
    return (
        <AppLayout
            title="Edit Mesin Laundry"
            subtitle="Perbarui data mesin laundry"
        >
            <Head title="Edit Mesin" />
            <MesinForm mesin={mesin} isEdit={true} />
        </AppLayout>
    );
}
