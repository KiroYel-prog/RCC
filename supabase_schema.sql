-- ============================================
-- RCC Database — PostgreSQL version for Supabase
-- ============================================

-- Drop tables in correct order
DROP TABLE IF EXISTS event_facilitator CASCADE;
DROP TABLE IF EXISTS certificate_layouts CASCADE;
DROP TABLE IF EXISTS certificates CASCADE;
DROP TABLE IF EXISTS registrations CASCADE;
DROP TABLE IF EXISTS notifications CASCADE;
DROP TABLE IF EXISTS events CASCADE;
DROP TABLE IF EXISTS facilitators CASCADE;
DROP TABLE IF EXISTS blood_donations CASCADE;
DROP TABLE IF EXISTS medical_records CASCADE;
DROP TABLE IF EXISTS pending_event_notifications CASCADE;
DROP TABLE IF EXISTS personal_access_tokens CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS cache CASCADE;
DROP TABLE IF EXISTS cache_locks CASCADE;
DROP TABLE IF EXISTS jobs CASCADE;
DROP TABLE IF EXISTS job_batches CASCADE;
DROP TABLE IF EXISTS failed_jobs CASCADE;
DROP TABLE IF EXISTS migrations CASCADE;

-- users
CREATE TABLE users (
  id bigserial PRIMARY KEY,
  name varchar(255) NOT NULL,
  first_name varchar(100) DEFAULT NULL,
  last_name varchar(100) DEFAULT NULL,
  middle_name varchar(100) DEFAULT NULL,
  email varchar(255) NOT NULL UNIQUE,
  role varchar(10) NOT NULL DEFAULT 'member',
  phone varchar(20) DEFAULT NULL,
  birthdate date DEFAULT NULL,
  gender varchar(10) DEFAULT NULL,
  address varchar(255) DEFAULT NULL,
  city varchar(100) DEFAULT NULL,
  province varchar(100) DEFAULT NULL,
  zip_code varchar(10) DEFAULT NULL,
  address_lat decimal(10,7) DEFAULT NULL,
  address_lng decimal(10,7) DEFAULT NULL,
  google_id varchar(255) DEFAULT NULL,
  facebook_id varchar(255) DEFAULT NULL,
  avatar varchar(255) DEFAULT NULL,
  oauth_provider varchar(50) DEFAULT NULL,
  email_verified_at timestamptz DEFAULT NULL,
  password varchar(255) DEFAULT NULL,
  profile_complete boolean NOT NULL DEFAULT false,
  remember_token varchar(100) DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- facilitators
CREATE TABLE facilitators (
  id bigserial PRIMARY KEY,
  name varchar(255) NOT NULL,
  title varchar(255) DEFAULT NULL,
  esign text DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- events
CREATE TABLE events (
  id bigserial PRIMARY KEY,
  title varchar(255) NOT NULL,
  description text DEFAULT NULL,
  location varchar(255) DEFAULT NULL,
  latitude decimal(10,7) DEFAULT NULL,
  longitude decimal(10,7) DEFAULT NULL,
  starts_at timestamp NOT NULL,
  ends_at timestamp NOT NULL,
  certificate_template varchar(255) DEFAULT NULL,
  certificate_template_data text DEFAULT NULL,
  is_active boolean NOT NULL DEFAULT true,
  is_archived boolean NOT NULL DEFAULT false,
  facilitator_id bigint DEFAULT NULL REFERENCES facilitators(id) ON DELETE SET NULL,
  facilitator_name varchar(255) DEFAULT NULL,
  facilitator_esign varchar(255) DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- event_facilitator pivot
CREATE TABLE event_facilitator (
  id bigserial PRIMARY KEY,
  event_id bigint NOT NULL REFERENCES events(id) ON DELETE CASCADE,
  facilitator_id bigint NOT NULL REFERENCES facilitators(id) ON DELETE CASCADE,
  sort_order int NOT NULL DEFAULT 0,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL,
  UNIQUE(event_id, facilitator_id)
);

-- registrations
CREATE TABLE registrations (
  id bigserial PRIMARY KEY,
  user_id bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  event_id bigint NOT NULL REFERENCES events(id) ON DELETE CASCADE,
  status varchar(20) NOT NULL DEFAULT 'registered',
  notified_upcoming boolean NOT NULL DEFAULT false,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL,
  UNIQUE(user_id, event_id)
);

-- certificates
CREATE TABLE certificates (
  id bigserial PRIMARY KEY,
  user_id bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  event_id bigint DEFAULT NULL REFERENCES events(id) ON DELETE SET NULL,
  event_title varchar(255) DEFAULT NULL,
  event_date date DEFAULT NULL,
  file_path varchar(255) DEFAULT NULL,
  file_data text DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- certificate_layouts
CREATE TABLE certificate_layouts (
  id bigserial PRIMARY KEY,
  event_id bigint NOT NULL REFERENCES events(id) ON DELETE CASCADE,
  fields text NOT NULL,
  logos text DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- notifications
CREATE TABLE notifications (
  id char(36) PRIMARY KEY,
  type varchar(255) NOT NULL,
  notifiable_type varchar(255) NOT NULL,
  notifiable_id bigint NOT NULL,
  data text NOT NULL,
  read_at timestamptz DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);
CREATE INDEX notifications_notifiable_idx ON notifications(notifiable_type, notifiable_id);

-- blood_donations
CREATE TABLE blood_donations (
  id bigserial PRIMARY KEY,
  user_id bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  donated_at date NOT NULL,
  venue varchar(255) DEFAULT NULL,
  blood_type varchar(10) DEFAULT NULL,
  volume_ml int DEFAULT NULL,
  status varchar(20) NOT NULL DEFAULT 'completed',
  notes text DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- medical_records
CREATE TABLE medical_records (
  id bigserial PRIMARY KEY,
  user_id bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  file_path varchar(255) DEFAULT NULL,
  file_data_mime varchar(100) DEFAULT NULL,
  file_data text DEFAULT NULL,
  original_name varchar(255) DEFAULT NULL,
  verified boolean NOT NULL DEFAULT false,
  blood_type varchar(10) DEFAULT NULL,
  hemoglobin varchar(20) DEFAULT NULL,
  blood_pressure varchar(20) DEFAULT NULL,
  weight varchar(20) DEFAULT NULL,
  exam_date date DEFAULT NULL,
  doctor_name varchar(255) DEFAULT NULL,
  extraction_status varchar(20) DEFAULT NULL,
  extraction_notes text DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- pending_event_notifications
CREATE TABLE pending_event_notifications (
  id bigserial PRIMARY KEY,
  user_id bigint NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  event_id bigint NOT NULL REFERENCES events(id) ON DELETE CASCADE,
  type varchar(50) NOT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);

-- personal_access_tokens (Sanctum)
CREATE TABLE personal_access_tokens (
  id bigserial PRIMARY KEY,
  tokenable_type varchar(255) NOT NULL,
  tokenable_id bigint NOT NULL,
  name varchar(255) NOT NULL,
  token varchar(64) NOT NULL UNIQUE,
  abilities text DEFAULT NULL,
  last_used_at timestamptz DEFAULT NULL,
  expires_at timestamptz DEFAULT NULL,
  created_at timestamptz DEFAULT NULL,
  updated_at timestamptz DEFAULT NULL
);
CREATE INDEX personal_access_tokens_tokenable_idx ON personal_access_tokens(tokenable_type, tokenable_id);

-- cache
CREATE TABLE cache (
  key varchar(255) PRIMARY KEY,
  value text NOT NULL,
  expiration int NOT NULL
);

CREATE TABLE cache_locks (
  key varchar(255) PRIMARY KEY,
  owner varchar(255) NOT NULL,
  expiration int NOT NULL
);

-- jobs
CREATE TABLE jobs (
  id bigserial PRIMARY KEY,
  queue varchar(255) NOT NULL,
  payload text NOT NULL,
  attempts smallint NOT NULL,
  reserved_at int DEFAULT NULL,
  available_at int NOT NULL,
  created_at int NOT NULL
);
CREATE INDEX jobs_queue_idx ON jobs(queue);

CREATE TABLE job_batches (
  id varchar(255) PRIMARY KEY,
  name varchar(255) NOT NULL,
  total_jobs int NOT NULL,
  pending_jobs int NOT NULL,
  failed_jobs int NOT NULL,
  failed_job_ids text NOT NULL,
  options text DEFAULT NULL,
  cancelled_at int DEFAULT NULL,
  created_at int NOT NULL,
  finished_at int DEFAULT NULL
);

CREATE TABLE failed_jobs (
  id bigserial PRIMARY KEY,
  uuid varchar(255) NOT NULL UNIQUE,
  connection text NOT NULL,
  queue text NOT NULL,
  payload text NOT NULL,
  exception text NOT NULL,
  failed_at timestamptz NOT NULL DEFAULT now()
);

-- migrations
CREATE TABLE migrations (
  id serial PRIMARY KEY,
  migration varchar(255) NOT NULL,
  batch int NOT NULL
);

INSERT INTO migrations (migration, batch) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2024_01_01_000010_create_events_table', 1),
('2024_01_01_000011_create_registrations_table', 1),
('2024_01_01_000012_create_certificates_table', 1),
('2024_01_01_000013_add_role_to_users_table', 1),
('2024_01_01_000014_create_certificate_layouts_table', 1),
('2024_01_01_000015_add_facilitator_to_events_table', 1),
('2024_01_01_000016_create_facilitators_table', 1),
('2024_01_01_000017_create_event_facilitator_table', 1),
('2024_01_01_000018_add_map_fields_to_events_table', 1),
('2024_01_01_000019_expand_users_table', 1),
('2024_01_01_000020_add_profile_complete_to_users', 1),
('2024_01_01_000021_store_files_in_database', 1),
('2024_01_01_000022_add_logos_to_certificate_layouts', 1),
('2024_01_01_000023_protect_certificates_on_event_delete', 1),
('2024_01_01_000024_add_event_title_to_certificates', 1),
('2024_01_01_000025_add_archived_to_events', 1),
('2024_01_01_000026_create_pending_event_notifications_table', 1),
('2024_01_01_000027_create_blood_donations_table', 1),
('2024_01_01_000028_add_extracted_fields_to_medical_records', 1),
('2026_04_11_041253_create_notifications_table', 1),
('2026_07_09_072305_create_personal_access_tokens_table', 1);

-- Admin account (password: admin)
INSERT INTO users (name, email, role, password, profile_complete, created_at, updated_at) VALUES
('Administrator', 'admin', 'admin', '$2y$12$Vro7UAu7rMv6CNzdndPW/eg0wdfREuZRPIubnm2qQ1AXMW4F/tiyC', true, now(), now());
