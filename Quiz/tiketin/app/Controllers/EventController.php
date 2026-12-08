<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use App\Services\BookingService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class EventController extends BaseController
{
    // ---------------------------------------------------------------------
    // Public Storefront: Event Listing & Event Detail
    // ---------------------------------------------------------------------

    public function index(): string
    {
        (new BookingService())->releaseExpiredBookings();

        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'category' => trim((string) $this->request->getGet('category')),
            'city'     => trim((string) $this->request->getGet('city')),
            'sort'     => trim((string) ($this->request->getGet('sort') ?: 'date_asc')),
        ];

        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        return view('public/events', [
            'title'      => 'Jelajahi Acara — TIKETIN',
            'activeMenu' => 'events',
            'events'     => $eventModel->getPublishedEvents($filters),
            'categories' => $categoryModel->getWithEventCount(),
            'cities'     => $eventModel->getDistinctCities(),
            'filters'    => $filters,
        ]);
    }

    public function show(string $slug): string
    {
        (new BookingService())->releaseExpiredBookings();

        $eventModel = new EventModel();
        $event      = $eventModel->findDetailBySlug($slug);

        $canPreviewUnpublished = $event && (
            $this->currentRole() === 'admin'
            || ($this->currentRole() === 'organizer' && (int) $event['organizer_id'] === $this->currentUserId())
        );

        if (! $event || ($event['status'] !== 'published' && ! $canPreviewUnpublished)) {
            throw PageNotFoundException::forPageNotFound('Acara yang Anda cari tidak ditemukan.');
        }

        $ticketCategories = (new TicketCategoryModel())->getByEvent((int) $event['id'], false);
        $relatedEvents    = array_values(array_filter(
            $eventModel->getPublishedEvents(['category' => $event['category_slug'], 'limit' => 4]),
            static fn ($e) => (int) $e['id'] !== (int) $event['id']
        ));

        return view('public/event_detail', [
            'title'            => $event['event_name'] . ' — TIKETIN',
            'activeMenu'       => 'events',
            'event'            => $event,
            'ticketCategories' => $ticketCategories,
            'relatedEvents'    => array_slice($relatedEvents, 0, 3),
            'adminFee'         => config(\Config\Tiketin::class)->adminFee,
        ]);
    }

    // ---------------------------------------------------------------------
    // Management Portal (Admin & Event Organizer)
    // ---------------------------------------------------------------------

    public function manageIndex(): string
    {
        $organizerId = $this->scopeOrganizerId();
        $status      = trim((string) $this->request->getGet('status'));
        $search      = trim((string) $this->request->getGet('q'));

        $events = (new EventModel())->getManagedEvents($organizerId, $status ?: null, $search ?: null);

        return view('management/events/index', [
            'title'        => 'Manajemen Acara — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'events',
            'events'       => $events,
            'statusFilter' => $status,
            'search'       => $search,
        ]);
    }

    public function create(): string
    {
        return view('management/events/form', [
            'title'        => 'Tambah Acara Baru — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'events',
            'mode'         => 'create',
            'event'        => null,
            'categories'   => (new EventCategoryModel())->orderBy('category_name', 'ASC')->findAll(),
            'organizers'   => $this->currentRole() === 'admin'
                ? array_merge((new UserModel())->getByRoleName('organizer'), (new UserModel())->getByRoleName('admin'))
                : [],
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'event_name'  => 'required|min_length[4]|max_length[180]',
            'category_id' => 'required|integer',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[160]',
            'city'        => 'required|max_length[80]',
            'description' => 'required|min_length[10]',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ((string) $this->request->getPost('end_time') <= (string) $this->request->getPost('start_time')) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai acara harus lebih besar dari jam mulai.');
        }

        $posterName = 'default-poster.svg';
        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $uploadResult = $this->handlePosterUpload($posterFile);
            if (! $uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $posterName = $uploadResult['filename'];
        }

        $eventModel = new EventModel();
        $baseSlug   = slugify_text((string) $this->request->getPost('event_name'));
        $slug       = $this->generateUniqueSlug($eventModel, $baseSlug);

        $organizerId = $this->currentRole() === 'admin' && (int) $this->request->getPost('organizer_id') > 0
            ? (int) $this->request->getPost('organizer_id')
            : $this->currentUserId();

        $eventId = $eventModel->insert([
            'organizer_id' => $organizerId,
            'category_id'  => (int) $this->request->getPost('category_id'),
            'event_name'   => trim((string) $this->request->getPost('event_name')),
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'poster'       => $posterName,
            'event_date'   => (string) $this->request->getPost('event_date'),
            'start_time'   => (string) $this->request->getPost('start_time'),
            'end_time'     => (string) $this->request->getPost('end_time'),
            'venue'        => trim((string) $this->request->getPost('venue')),
            'city'         => trim((string) $this->request->getPost('city')),
            'address'      => trim((string) $this->request->getPost('address')),
            'status'       => (string) $this->request->getPost('status'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
        ], true);

        (new ActivityLogService())->log(
            $this->currentUserId(),
            'event.created',
            'Menambahkan acara baru: ' . $this->request->getPost('event_name')
        );

        return redirect()->to($this->portalPrefix() . '/events/' . $eventId . '/tickets')
            ->with('success', 'Acara berhasil dibuat! Sekarang tambahkan kategori tiket dan kuotanya.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        return view('management/events/form', [
            'title'        => 'Edit Acara — TIKETIN',
            'portalPrefix' => $this->portalPrefix(),
            'activeNav'    => 'events',
            'mode'         => 'edit',
            'event'        => $event,
            'categories'   => (new EventCategoryModel())->orderBy('category_name', 'ASC')->findAll(),
            'organizers'   => $this->currentRole() === 'admin'
                ? array_merge((new UserModel())->getByRoleName('organizer'), (new UserModel())->getByRoleName('admin'))
                : [],
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        $rules = [
            'event_name'  => 'required|min_length[4]|max_length[180]',
            'category_id' => 'required|integer',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[160]',
            'city'        => 'required|max_length[80]',
            'description' => 'required|min_length[10]',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ((string) $this->request->getPost('end_time') <= (string) $this->request->getPost('start_time')) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai acara harus lebih besar dari jam mulai.');
        }

        $posterName = $event['poster'];
        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $uploadResult = $this->handlePosterUpload($posterFile);
            if (! $uploadResult['success']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $posterName = $uploadResult['filename'];
        }

        $updateData = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_name'  => trim((string) $this->request->getPost('event_name')),
            'description' => trim((string) $this->request->getPost('description')),
            'poster'      => $posterName,
            'event_date'  => (string) $this->request->getPost('event_date'),
            'start_time'  => (string) $this->request->getPost('start_time'),
            'end_time'    => (string) $this->request->getPost('end_time'),
            'venue'       => trim((string) $this->request->getPost('venue')),
            'city'        => trim((string) $this->request->getPost('city')),
            'address'     => trim((string) $this->request->getPost('address')),
            'status'      => (string) $this->request->getPost('status'),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ];

        if ($this->currentRole() === 'admin' && (int) $this->request->getPost('organizer_id') > 0) {
            $updateData['organizer_id'] = (int) $this->request->getPost('organizer_id');
        }

        (new EventModel())->update($id, $updateData);

        (new ActivityLogService())->log(
            $this->currentUserId(),
            'event.updated',
            'Memperbarui acara: ' . $updateData['event_name']
        );

        return redirect()->to($this->portalPrefix() . '/events')->with('success', 'Data acara berhasil diperbarui.');
    }

    public function updateStatus(int $id): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Acara tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['draft', 'published', 'archived'], true)) {
            return redirect()->back()->with('error', 'Status publikasi tidak valid.');
        }

        (new EventModel())->update($id, ['status' => $status]);
        (new ActivityLogService())->log($this->currentUserId(), 'event.status', "Status acara {$event['event_name']} diubah ke {$status}");

        return redirect()->back()->with('success', 'Status publikasi acara berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to($this->portalPrefix() . '/events')->with('error', 'Acara tidak ditemukan.');
        }

        (new EventModel())->update($id, ['status' => 'archived']);
        (new EventModel())->delete($id); // Soft delete preserves historical bookings

        (new ActivityLogService())->log($this->currentUserId(), 'event.archived', 'Mengarsipkan/menghapus acara: ' . $event['event_name']);

        return redirect()->to($this->portalPrefix() . '/events')->with('success', 'Acara berhasil diarsipkan/dihapus.');
    }

    private function findAuthorizedEvent(int $id): ?array
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            return null;
        }
        if ($this->currentRole() !== 'admin' && (int) $event['organizer_id'] !== $this->currentUserId()) {
            return null;
        }

        return $event;
    }

    private function generateUniqueSlug(EventModel $model, string $baseSlug): string
    {
        $slug    = $baseSlug;
        $counter = 1;
        while ($model->withDeleted()->where('slug', $slug)->first()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    private function handlePosterUpload(\CodeIgniter\HTTP\Files\UploadedFile $file): array
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $mime         = $file->getMimeType();

        if (! in_array($mime, $allowedMimes, true)) {
            return ['success' => false, 'message' => 'Format poster harus JPG, PNG, atau WEBP.'];
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return ['success' => false, 'message' => 'Ukuran file poster maksimal 2 MB.'];
        }

        $targetDir = FCPATH . 'uploads/posters';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        return ['success' => true, 'filename' => $newName];
    }
}
