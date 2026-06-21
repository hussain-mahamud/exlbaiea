You are a senior Laravel architect, backend engineer, and UI/UX developer.

Build a complete production-ready Laravel Blade application.

==================================================
PROJECT INFORMATION
==================================================

Project Name:

Exotic Birds and Animal Import Export Society

Short Name:

EXLBAIEA


Application Type:

Society Management System

The system contains:

1. Public Landing Website
2. Member Portal
3. Admin Panel


==================================================
TECH STACK
==================================================

Use:

- Latest stable Laravel
- Laravel Blade
- Tailwind CSS
- Alpine.js
- MySQL/PostgreSQL compatible
- Laravel Authentication
- Laravel Policies/Gates
- Service Layer architecture
- Form Requests
- Notifications
- Queues where required


Follow:

- Clean MVC
- SOLID principles
- Maintainable code
- Secure coding practices


Avoid:

- Fat controllers
- Duplicate logic
- Hardcoded content


==================================================
CORE REQUIREMENT
==================================================

Create a society website where:

Public users can:

- View society information
- View events
- View seminars
- View notices
- View rules
- View schedules
- View gallery
- Register membership


Members can:

- Login after approval
- Manage profile
- Submit payment information
- View society updates


President/Secretary/Admin can:

- Manage members
- Approve memberships
- Manage website content
- Manage finances
- Generate reports


==================================================
PUBLIC LANDING WEBSITE
==================================================


Create a premium, responsive, modern landing page.


Header:

- Society logo
- Society name
- Navigation menu
- Login button
- Membership registration button


Menus should be dynamic from database.


--------------------------------------------------
HOME PAGE
--------------------------------------------------

Sections:

Hero banner

About society

President message

Secretary message

Upcoming events

Upcoming seminars

Latest notices

Rules highlights

Work schedule preview

Gallery preview

Membership CTA

Contact information



--------------------------------------------------
ABOUT US
--------------------------------------------------

Admin manageable:

- History
- Mission
- Vision
- Objectives
- Society information


--------------------------------------------------
PRESIDENT MESSAGE
--------------------------------------------------

Fields:

- Photo
- Name
- Designation
- Message


--------------------------------------------------
SECRETARY MESSAGE
--------------------------------------------------

Fields:

- Photo
- Name
- Designation
- Message



--------------------------------------------------
EVENT MANAGEMENT
--------------------------------------------------

CRUD:

Events


Fields:

- Title
- Description
- Image
- Date
- Time
- Venue
- Status


Public:

- Upcoming events
- Previous events
- Event details



--------------------------------------------------
SEMINAR MANAGEMENT
--------------------------------------------------

CRUD:

Seminars


Fields:

- Title
- Description
- Speaker
- Date
- Venue
- Images


Public can view seminars.



--------------------------------------------------
NOTICE MANAGEMENT
--------------------------------------------------

CRUD:

Notices


Fields:

- Title
- Description
- Publish date
- Attachment


Support:

PDF upload

Document download



--------------------------------------------------
GALLERY MANAGEMENT
--------------------------------------------------

Album based gallery.


Features:

Albums

Images

Captions

Categories


Public:

Gallery view



--------------------------------------------------
CONTACT SECTION
--------------------------------------------------

Manage:

- Address
- Phone
- Email
- Social links


Contact form:

Store messages in admin panel.



==================================================
RULES & REGULATIONS
==================================================


Create CMS module.


Admin can manage:

- Title
- Content
- Sections
- Attachments
- Status
- Sort order


Public page:

Rules and regulations

Member guidelines

Code of conduct


Features:

- Search
- Print view
- Document download



==================================================
WORK SCHEDULE / ACTIVITY CALENDAR
==================================================


Create schedule module.


Admin can create:


- Activity name
- Description
- Date
- Start time
- End time
- Location
- Responsible person
- Attachment


Public:

Show:

- Upcoming activities
- Calendar view
- Previous activities



==================================================
MEMBERSHIP REGISTRATION
==================================================


Create detailed registration form.


Fields:


Personal:

- Name
- Email
- Phone
- Date of birth
- Address
- Country
- Profession


Society:

- Membership type
- Bird/animal interest
- Experience
- Notes


Documents:

- Profile image
- Identity document


Additional dynamic fields should be supported.



==================================================
PAYMENT WITHOUT PAYMENT GATEWAY
==================================================


No online payment gateway.


Support:


Option 1:

During registration:

User enters:

- Amount
- Payment method
- Transaction ID
- Payment proof attachment


Option 2:

Register first.

After login:

Submit payment details.


Payment status:

pending

verified

rejected



==================================================
MEMBERSHIP APPROVAL WORKFLOW
==================================================


IMPORTANT:


After registration:

Member CANNOT login immediately.


Account status:

pending


Login attempt:

Show:

"Your membership is waiting for approval"



Only approved members can login.



==================================================
APPROVAL HIERARCHY SYSTEM
==================================================


Create configurable approval system.



Admin settings:


membership approval level


Values:


1

or

2



--------------------------------------------------

If approval level = 1:


Registration

   |

First Approver

   |

Approved

   |

Login Enabled



--------------------------------------------------

If approval level = 2:


Registration

   |

First Approver

   |

Second Approver

   |

Approved

   |

Login Enabled



==================================================
APPROVER CONFIGURATION
==================================================


Admin can configure:



First Approver:

- Select user


Second Approver:

- Select user



Example:


President -> Level 1

Secretary -> Level 2



Approval should not be hardcoded.



==================================================
APPROVAL HISTORY
==================================================


Create:


membership_approvals


Fields:


id

member_id

approver_id

approval_level

status

remarks

approved_at

rejected_at



Statuses:


pending

approved

rejected



Keep complete history.



==================================================
MEMBER MANAGEMENT
==================================================


Admin/President/Secretary can:


View members


Filter:

- Pending
- Active
- Suspended
- Blocked
- Inactive


Actions:


Approve

Reject

Suspend

Block

Activate



Member profile:


Show:

Personal info

Documents

Payment history

Approval history

Membership status



==================================================
AUTHENTICATION
==================================================


Implement:


Registration

Login

Logout

Forgot password

Reset password

Email verification

Change password

Profile management



Login validation:


Allowed:

active users only



Blocked:


pending

inactive

blocked

suspended



==================================================
ROLE SYSTEM
==================================================


Simple roles:



Super Admin

President

Secretary

Member



Permissions:


Super Admin:

Everything


President:

- Member approval
- Content management
- Finance


Secretary:

- Member approval
- Content management
- Finance


Member:

- Profile
- Payment
- Society information



Use:

Policies

Gates



==================================================
ADMIN PANEL
==================================================


Create dashboard.


Widgets:


Total Members

Pending Approvals

Active Members

Events

Seminars

Notices

Total Income

Total Expense

Balance



Sidebar:


Dashboard


Members

- All Members
- Approval Queue
- Approval History


Content

- Pages
- Menus
- Banners
- Messages
- Events
- Seminars
- Notices
- Gallery
- Rules
- Work Schedule


Finance

- Income
- Expense
- Reports


Settings

- Approval Settings
- General Settings



==================================================
FINANCIAL MANAGEMENT
==================================================


President and Secretary can manage finances.



Income:


Fields:


Category

Amount

Date

Description

Created By



Expense:


Fields:


Category

Amount

Date

Description

Created By



Categories:


Income:

Membership fee

Donation

Event income

Other



Expense:

Event cost

Office expense

Maintenance

Other



Reports:


Daily

Monthly

Yearly


Filters:


Date range

Category



Show:


Total Income

Total Expense

Net Balance



Export:


PDF

Excel



==================================================
NOTIFICATION SYSTEM
==================================================


Email notifications:


Member registration

Approval

Rejection

Payment submission

Password reset



==================================================
DATABASE DESIGN
==================================================


Create migrations for:


users

roles

permissions

members

membership_payments

payment_transactions

membership_approvals

approval_settings

pages

menus

banners

messages

events

seminars

notices

gallery_albums

gallery_images

rules_regulations

work_schedules

income_categories

expense_categories

income_records

expense_records

contact_messages

settings


Use:


Foreign keys

Indexes

Soft deletes

Timestamps



==================================================
SECURITY
==================================================


Implement:


CSRF protection

Validation

File upload security

Authorization

Rate limiting

Password hashing

Activity logs



==================================================
IMPLEMENTATION ORDER
==================================================


Build in this order:


1. Project structure

2. Database architecture

3. Authentication

4. Roles and permissions

5. Member registration workflow

6. Approval hierarchy

7. Admin panel layout

8. Landing page

9. CMS modules

10. Events/Seminars/Notices

11. Gallery

12. Finance

13. Reports

14. Notifications

15. Testing



Generate:

- migrations
- models
- controllers
- requests
- services
- policies
- routes
- blade views
- seeders
- factories
- tests


Make the final application production ready.