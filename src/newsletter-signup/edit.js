import { __ } from "@wordpress/i18n";
import { useBlockProps, InspectorControls } from "@wordpress/block-editor";
import { Placeholder, PanelBody, TextControl } from "@wordpress/components";

export default function Edit({ attributes, setAttributes }) {
    const { heading } = attributes;

    const setHeading = (value) => {
        setAttributes({
            heading: value
        });
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title="Settings">
                    <TextControl
                        label="Heading"
                        help="Enter a newsletter heading"
                        value={heading}
                        onChange={setHeading}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...useBlockProps()}>
                <div className="inner">
                    <h2>{heading}</h2>
                    <form
                        className="newsletter-signup-form"
                        onSubmit={(e) => e.preventDefault()}
                    >
                        <label data-field="firstname">
                            <span className="label">Firstname</span>
                            <input
                                type="text"
                                name="firstname"
                                className="newsletter-signup-input"
                                placeholder="Enter your firstname"
                                disabled
                            />
                        </label>

                        <label data-field="surname">
                            <span className="label">Surname</span>
                            <input
                                type="text"
                                name="surname"
                                className="newsletter-signup-input"
                                placeholder="Enter your surname"
                                disabled
                            />
                        </label>

                        <label data-field="email">
                            <span className="label">Email Address</span>
                            <input
                                type="email"
                                name="email"
                                className="newsletter-signup-input"
                                placeholder="Enter your email address"
                                disabled
                            />
                        </label>

                        <button
                            type="button"
                            className="newsletter-signup-button"
                            disabled
                        >
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </>
    );
}
