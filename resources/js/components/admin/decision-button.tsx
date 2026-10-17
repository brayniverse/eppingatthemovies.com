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
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import type { RouteFormDefinition } from '@/wayfinder';

/**
 * A button that confirms a decision on an application, with an optional message
 * that is emailed to the applicant.
 */
export default function DecisionButton({
    form,
    label,
    description,
    destructive = false,
}: {
    form: RouteFormDefinition<'post'>;
    label: string;
    description: string;
    destructive?: boolean;
}) {
    const id = `message-${label.toLowerCase()}`;

    return (
        <Dialog>
            <DialogTrigger asChild>
                <Button variant={destructive ? 'secondary' : 'default'}>
                    {label}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogTitle>{label}?</DialogTitle>
                <DialogDescription>{description}</DialogDescription>
                <Form
                    {...form}
                    options={{ preserveScroll: true }}
                    className="space-y-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor={id}>
                                    Message to the applicant (optional)
                                </Label>
                                <Textarea id={id} name="message" rows={3} />
                                <InputError message={errors.message} />
                                <InputError message={errors.decision} />
                            </div>
                            <DialogFooter className="gap-2">
                                <DialogClose asChild>
                                    <Button type="button" variant="secondary">
                                        Back
                                    </Button>
                                </DialogClose>
                                <Button
                                    type="submit"
                                    variant={
                                        destructive ? 'destructive' : 'default'
                                    }
                                    disabled={processing}
                                >
                                    {label}
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
