import app from 'flarum/admin/app';
import Admin from 'flarum/common/extenders/Admin';
import RubricPage from './components/RubricPage';

export default [
  new Admin().page(RubricPage).permission(
    () => ({
      icon: 'fas fa-bookmark',
      label: app.translator.trans('ernestdefoe-rubric.admin.permission_staff_prefixes'),
      permission: 'rubric.useStaffPrefixes',
    }),
    'moderate'
  ),
];
