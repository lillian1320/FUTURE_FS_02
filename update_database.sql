-- Add new columns to leads table
ALTER TABLE leads ADD COLUMN follow_up_date DATE NULL;
ALTER TABLE leads ADD COLUMN lead_source VARCHAR(100) NULL;

