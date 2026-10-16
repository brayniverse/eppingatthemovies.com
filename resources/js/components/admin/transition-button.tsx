import { Form } from '@inertiajs/react';
import ScreeningTransitionController from '@/actions/App/Http/Controllers/Admin/ScreeningTransitionController';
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

export type TransitionOption = {
    value: string;
    label: string;
    requires_comment: boolean;
};

export default function TransitionButton({
    screeningId,
    transition,
}: {
    screeningId: number;
    transition: TransitionOption;
}) {
    const destructive = ['reject', 'unpublish', 'cancel'].includes(
        transition.value,
    );

    return (
        <Dialog>
            <DialogTrigger asChild>
                <Button variant={destructive ? 'secondary' : 'default'}>
                    {transition.label}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogTitle>{transition.label}?</DialogTitle>
                <DialogDescription>
                    {transition.requires_comment
                        ? 'Explain what needs to change. The submitter will be emailed your comment.'
                        : 'Add an optional comment for the history.'}
                </DialogDescription>
                <Form
                    {...ScreeningTransitionController.store.form({
                        screening: screeningId,
                        transition: transition.value,
                    })}
                    options={{ preserveScroll: true }}
                    className="space-y-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor={`comment-${transition.value}`}>
                                    Comment
                                </Label>
                                <Textarea
                                    id={`comment-${transition.value}`}
                                    name="comment"
                                    rows={3}
                                    required={transition.requires_comment}
                                />
                                <InputError message={errors.comment} />
                                <InputError message={errors.transition} />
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
                                    {transition.label}
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
