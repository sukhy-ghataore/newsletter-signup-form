import { __ } from "@wordpress/i18n";
import { useBlockProps } from "@wordpress/block-editor";
import { Placeholder } from "@wordpress/components";

export default function Edit({ attributes, setAttributes }) {
    return (
        <>
            <div {...useBlockProps()}>
                <Placeholder
                    label="A simple newsletter signup form"
                    instructions="Add a newsletter signup form"
                />
            </div>
        </>
    );
}
