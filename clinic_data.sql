-- Insert addresses with Google Maps links
INSERT INTO clinic_addresses (street_address, city, state, postal_code, maps_link) VALUES
(
    '123 Main Street',
    'New York',
    'NY',
    '10001',
    'https://www.google.com/maps?q=Veterinary+Clinic+123+Main+Street+New+York+NY+10001'
),
(
    '456 Park Avenue',
    'Brooklyn',
    'NY',
    '11201',
    'https://www.google.com/maps?q=Pet+Care+Clinic+456+Park+Avenue+Brooklyn+NY+11201'
),
(
    '789 Broadway',
    'Queens',
    'NY',
    '11375',
    'https://www.google.com/maps?q=Animal+Hospital+789+Broadway+Queens+NY+11375'
),
(
    '321 5th Avenue',
    'Manhattan',
    'NY',
    '10016',
    'https://www.google.com/maps?q=Pet+Wellness+Center+321+5th+Avenue+Manhattan+NY+10016'
),
(
    '555 Ocean Drive',
    'Staten Island',
    'NY',
    '10305',
    'https://www.google.com/maps?q=Island+Pet+Clinic+555+Ocean+Drive+Staten+Island+NY+10305'
);

-- Insert clinic information
INSERT INTO clinics (clinic_name, address_id, description, phone, email, opening_hours) VALUES
(
    'Central Pet Care Clinic',
    1,
    'A state-of-the-art veterinary facility providing comprehensive pet care services including preventive care, surgery, and emergency services. We have a team of experienced veterinarians and modern medical equipment.',
    '(212) 555-0101',
    'info@centralpetcare.com',
    'Monday - Friday: 8:00 AM - 8:00 PM\nSaturday: 9:00 AM - 6:00 PM\nSunday: 10:00 AM - 4:00 PM\nEmergency Services: 24/7'
),
(
    'Brooklyn Pet Wellness Center',
    2,
    'Specializing in holistic and traditional veterinary medicine. We offer routine check-ups, vaccinations, dental care, and alternative therapies for your pets well-being.',
    '(718) 555-0202',
    'care@brooklynpetwellness.com',
    'Monday - Friday: 9:00 AM - 7:00 PM\nSaturday: 10:00 AM - 5:00 PM\nSunday: Closed'
),
(
    'Queens Animal Hospital',
    3,
    'A full-service animal hospital offering advanced diagnostic and surgical services. We pride ourselves on providing compassionate care for all pets, from routine check-ups to complex medical procedures.',
    '(718) 555-0303',
    'appointments@queensvet.com',
    'Monday - Thursday: 8:00 AM - 9:00 PM\nFriday: 8:00 AM - 6:00 PM\nSaturday - Sunday: 9:00 AM - 5:00 PM'
),
(
    'Manhattan Veterinary Group',
    4,
    'Premium pet healthcare in the heart of Manhattan. Our facility features the latest medical technology and a team of specialists covering all aspects of veterinary medicine.',
    '(212) 555-0404',
    'contact@manhattanvetgroup.com',
    'Monday - Friday: 7:00 AM - 10:00 PM\nSaturday - Sunday: 8:00 AM - 8:00 PM\nEmergency Care Available'
),
(
    'Staten Island Pet Hospital',
    5,
    'Your trusted neighborhood veterinary hospital providing comprehensive medical care, surgery, and boarding services. We treat your pets like family.',
    '(718) 555-0505',
    'info@statenislandpethospital.com',
    'Monday - Friday: 8:30 AM - 7:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed\nEmergency Service Available 24/7'
);
