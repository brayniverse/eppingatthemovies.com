import { Form } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { RouteFormDefinition } from '@/wayfinder';

export default function ConfirmDelete({
    form,
    label,
    title,
    description,
}: {
    form: RouteFormDefinition<'post'>;
    label: string;
    title: string;
    description: string;
}) {
    return (
        <Dialog>
            <DialogTrigger asChild>
                <Button variant="destructive">{label}</Button>
            </DialogTrigger>
            <DialogContent>
                <DialogTitle>{title}</DialogTitle>
                <DialogDescription>{description}</DialogDescription>
                <Form {...form} options={{ preserveScroll: true }}>
                    {({ processing, errors }) => (
                        <>
                            <InputError message={errors.delete} />
                            <DialogFooter className="mt-4 gap-2">
                                <DialogClose asChild>
                                    <Button variant="secondary">Cancel</Button>
                                </DialogClose>
                                <Button
                                    variant="destructive"
                                    disabled={processing}
                                    asChild
                                >
                                    <button type="submit">{label}</button>
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
