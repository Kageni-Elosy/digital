-- Add archived column to deliveries table for hiding from UI
-- Deliveries remain in database but won't show in UI views

ALTER TABLE deliveries ADD COLUMN archived TINYINT(1) DEFAULT 0 AFTER price_per_kg;

-- This allows flexible archiving:
-- archived = 0 (default) → Shows in UI
-- archived = 1 → Hidden from UI (but still in database)
